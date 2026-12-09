<?php declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;
use Throwable;

class Book
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function allWithDetails(string $search = ''): array
    {
        $sql = "
        SELECT 
            b.*,
            GROUP_CONCAT(DISTINCT a.first_name, ' ', a.last_name SEPARATOR ', ') AS authors,
            GROUP_CONCAT(DISTINCT p.pub_name SEPARATOR ', ') AS publishers,
            inv.total_stock
        FROM books b
        LEFT JOIN author_books ab ON ab.book_id = b.book_id
        LEFT JOIN authors a ON a.author_id = ab.author_id
        LEFT JOIN publisher_books pb ON pb.book_id = b.book_id
        LEFT JOIN publishers p ON p.pub_id = pb.pub_id
        LEFT JOIN (
            SELECT book_id, SUM(quantity) AS total_stock
            FROM inventory
            GROUP BY book_id
        ) inv ON inv.book_id = b.book_id
    ";

        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE b.title LIKE :search_title OR b.isbn LIKE :search_isbn ';
            $term = '%' . $search . '%';
            $params['search_title'] = $term;
            $params['search_isbn'] = $term;
        }

        $sql .= ' GROUP BY b.book_id ORDER BY b.created_at DESC, b.book_id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function find(int $bookId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM books WHERE book_id = :book_id LIMIT 1');
        $stmt->execute(['book_id' => $bookId]);
        $book = $stmt->fetch();

        if ($book === false) {
            return null;
        }

        $authorStmt = $this->db->prepare('SELECT author_id FROM author_books WHERE book_id = :book_id');
        $authorStmt->execute(['book_id' => $bookId]);
        $book['author_ids'] = array_map('intval', $authorStmt->fetchAll(PDO::FETCH_COLUMN));

        $pubStmt = $this->db->prepare('SELECT pub_id FROM publisher_books WHERE book_id = :book_id');
        $pubStmt->execute(['book_id' => $bookId]);
        $book['pub_ids'] = array_map('intval', $pubStmt->fetchAll(PDO::FETCH_COLUMN));

        return $book;
    }

    public function getAllAuthors(): array
    {
        return $this
            ->db
            ->query('SELECT author_id, first_name, last_name FROM authors ORDER BY last_name, first_name')
            ->fetchAll();
    }

    public function getAllPublishers(): array
    {
        return $this
            ->db
            ->query('SELECT pub_id, pub_name FROM publishers ORDER BY pub_name')
            ->fetchAll();
    }

    public function create(array $data, array $authorIds = [], array $pubIds = []): int
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare('
                INSERT INTO books (title, isbn, publish_year, price, description)
                VALUES (:title, :isbn, :publish_year, :price, :description)
            ');
            $stmt->execute([
                'title' => $data['title'],
                'isbn' => $data['isbn'] !== '' ? $data['isbn'] : null,
                'publish_year' => $data['publish_year'] !== '' ? (int) $data['publish_year'] : null,
                'price' => (float) $data['price'],
                'description' => $data['description'] !== '' ? $data['description'] : null,
            ]);

            $bookId = (int) $this->db->lastInsertId();
            $this->syncRelations($bookId, $authorIds, $pubIds);

            $this->db->commit();
            return $bookId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update(int $bookId, array $data, array $authorIds = [], array $pubIds = []): void
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare('
                UPDATE books
                SET title = :title,
                    isbn = :isbn,
                    publish_year = :publish_year,
                    price = :price,
                    description = :description
                WHERE book_id = :book_id
            ');
            $stmt->execute([
                'book_id' => $bookId,
                'title' => $data['title'],
                'isbn' => $data['isbn'] !== '' ? $data['isbn'] : null,
                'publish_year' => $data['publish_year'] !== '' ? (int) $data['publish_year'] : null,
                'price' => (float) $data['price'],
                'description' => $data['description'] !== '' ? $data['description'] : null,
            ]);

            $this->syncRelations($bookId, $authorIds, $pubIds);

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function findOrCreateAuthors(string $authorsCsv): array
    {
        if ($authorsCsv === '') {
            return [];
        }

        $ids = [];
        $findStmt = $this->db->prepare("
            SELECT author_id FROM authors
            WHERE first_name = :first_name AND COALESCE(last_name, '') = :last_name
            LIMIT 1
        ");
        $insertStmt = $this->db->prepare('
            INSERT INTO authors (first_name, last_name)
            VALUES (:first_name, :last_name)
        ');

        foreach (explode(',', $authorsCsv) as $rawName) {
            $fullName = trim($rawName);
            if ($fullName === '') {
                continue;
            }

            $parts = preg_split('/\s+/', $fullName, 2) ?: [$fullName];
            $firstName = $parts[0];
            $lastName = $parts[1] ?? '';

            $findStmt->execute([
                'first_name' => $firstName,
                'last_name' => $lastName,
            ]);
            $existingId = $findStmt->fetchColumn();

            if ($existingId !== false) {
                $ids[] = (int) $existingId;
            } else {
                $insertStmt->execute([
                    'first_name' => $firstName,
                    'last_name' => $lastName !== '' ? $lastName : null,
                ]);
                $ids[] = (int) $this->db->lastInsertId();
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * @return array<int, int>
     */
    public function findOrCreatePublishers(string $publishersCsv): array
    {
        if ($publishersCsv === '') {
            return [];
        }

        $ids = [];
        $findStmt = $this->db->prepare('SELECT pub_id FROM publishers WHERE pub_name = :pub_name LIMIT 1');
        $insertStmt = $this->db->prepare('INSERT INTO publishers (pub_name) VALUES (:pub_name)');

        foreach (explode(',', $publishersCsv) as $rawPub) {
            $pubName = trim($rawPub);
            if ($pubName === '') {
                continue;
            }

            $findStmt->execute(['pub_name' => $pubName]);
            $existingId = $findStmt->fetchColumn();

            if ($existingId !== false) {
                $ids[] = (int) $existingId;
            } else {
                $insertStmt->execute(['pub_name' => $pubName]);
                $ids[] = (int) $this->db->lastInsertId();
            }
        }

        return array_values(array_unique($ids));
    }

    public function delete(int $bookId): void
    {
        $stmt = $this->db->prepare('DELETE FROM books WHERE book_id = :book_id');
        $stmt->execute(['book_id' => $bookId]);
    }

    private function syncRelations(int $bookId, array $authorIds, array $pubIds): void
    {
        $this->db->prepare('DELETE FROM author_books WHERE book_id = :book_id')->execute(['book_id' => $bookId]);
        if ($authorIds !== []) {
            $authorInsert = $this->db->prepare('INSERT INTO author_books (book_id, author_id) VALUES (:book_id, :author_id)');
            foreach (array_unique(array_map('intval', $authorIds)) as $authorId) {
                if ($authorId > 0) {
                    $authorInsert->execute(['book_id' => $bookId, 'author_id' => $authorId]);
                }
            }
        }

        $this->db->prepare('DELETE FROM publisher_books WHERE book_id = :book_id')->execute(['book_id' => $bookId]);
        if ($pubIds !== []) {
            $pubInsert = $this->db->prepare('INSERT INTO publisher_books (book_id, pub_id) VALUES (:book_id, :pub_id)');
            foreach (array_unique(array_map('intval', $pubIds)) as $pubId) {
                if ($pubId > 0) {
                    $pubInsert->execute(['book_id' => $bookId, 'pub_id' => $pubId]);
                }
            }
        }
    }
}
?>