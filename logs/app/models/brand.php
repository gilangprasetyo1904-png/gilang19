<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Brand
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id) AS product_count
             FROM brands b
             ORDER BY b.name ASC'
        );
        return $stmt->fetchAll();
    }

    public function create(string $name): int
    {
        $stmt = $this->db->prepare('INSERT INTO brands (name, slug) VALUES (:name, :slug)');
        $stmt->execute([
            'name' => trim($name),
            'slug' => slugify($name),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM brands WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function allSpecs(): array
    {
        $stmt = $this->db->query('SELECT * FROM sizes ORDER BY sort_order ASC, name ASC');
        return $stmt->fetchAll();
    }

    public function createSpec(string $name, int $sortOrder = 0): int
    {
        $stmt = $this->db->prepare('INSERT INTO sizes (name, sort_order) VALUES (:name, :sort_order)');
        $stmt->execute([
            'name' => trim($name),
            'sort_order' => $sortOrder,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function deleteSpec(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM sizes WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function allColors(): array
    {
        $stmt = $this->db->query('SELECT * FROM colors ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    public function createColor(string $name, string $hexCode = '#1e293b'): int
    {
        $stmt = $this->db->prepare('INSERT INTO colors (name, hex_code) VALUES (:name, :hex_code)');
        $stmt->execute([
            'name' => trim($name),
            'hex_code' => trim($hexCode),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function deleteColor(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM colors WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}