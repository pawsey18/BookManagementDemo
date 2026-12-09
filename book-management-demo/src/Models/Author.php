<?php declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Author
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function allWithBookCounts(): array
    {
        $sql = '
            SELECT
                a.*,
                COUNT(ab.book_id) AS book_count
            FROM authors a
            LEFT JOIN author_books ab ON ab.author_id = a.author_id
            GROUP BY a.author_id
            ORDER BY a.last_name, a.first_name, a.author_id
        ';

        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $authorId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM authors WHERE author_id = :author_id LIMIT 1');
        $stmt->execute(['author_id' => $authorId]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('
            INSERT INTO authors (first_name, last_name)
            VALUES (:first_name, :last_name)
        ');
        $stmt->execute([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] !== '' ? $data['last_name'] : null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $authorId, array $data): void
    {
        $stmt = $this->db->prepare('
            UPDATE authors
            SET first_name = :first_name,
                last_name = :last_name
            WHERE author_id = :author_id
        ');
        $stmt->execute([
            'author_id' => $authorId,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] !== '' ? $data['last_name'] : null,
        ]);
    }

    public function delete(int $authorId): void
    {
        $stmt = $this->db->prepare('DELETE FROM authors WHERE author_id = :author_id');
        $stmt->execute(['author_id' => $authorId]);
    }
}
