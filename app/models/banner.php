<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Banner
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM banners ORDER BY sort_order ASC, id DESC');
        return $stmt->fetchAll();
    }

    public function getActive(): array
    {
        $stmt = $this->db->query('SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM banners WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO banners (title, subtitle, image_path, link_url, is_active, sort_order)
             VALUES (:title, :subtitle, :image_path, :link_url, :is_active, :sort_order)'
        );
        $stmt->execute([
            'title' => trim($data['title']),
            'subtitle' => trim((string) ($data['subtitle'] ?? '')),
            'image_path' => $data['image_path'] ?? null,
            'link_url' => trim((string) ($data['link_url'] ?? '/katalog')),
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM banners WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}