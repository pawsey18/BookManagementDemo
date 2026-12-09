<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Publisher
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
                p.*,
                COUNT(pb.book_id) AS book_count
            FROM publishers p
            LEFT JOIN publisher_books pb ON pb.pub_id = p.pub_id
            GROUP BY p.pub_id
            ORDER BY p.pub_name, p.pub_id
        ';

        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $pubId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM publishers WHERE pub_id = :pub_id LIMIT 1');
        $stmt->execute(['pub_id' => $pubId]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO publishers (pub_name) VALUES (:pub_name)');
        $stmt->execute(['pub_name' => $data['pub_name']]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $pubId, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE publishers SET pub_name = :pub_name WHERE pub_id = :pub_id');
        $stmt->execute([
            'pub_id' => $pubId,
            'pub_name' => $data['pub_name'],
        ]);
    }

    public function delete(int $pubId): void
    {
        $stmt = $this->db->prepare('DELETE FROM publishers WHERE pub_id = :pub_id');
        $stmt->execute(['pub_id' => $pubId]);
    }
}