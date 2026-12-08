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
        GROUP BY b.book_id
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
}
?>