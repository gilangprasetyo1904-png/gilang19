<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class ProductVariant
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getByProduct(int $productId): array
    {
        $stmt = $this->db->prepare(
            'SELECT pv.*, s.name AS spec_name, c.name AS color_name, c.hex_code
             FROM product_variants pv
             INNER JOIN sizes s ON pv.size_id = s.id
             INNER JOIN colors c ON pv.color_id = c.id
             WHERE pv.product_id = :product_id
             ORDER BY s.sort_order ASC, c.name ASC'
        );
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll();
    }

    public function getAllWithProduct(): array
    {
        $stmt = $this->db->query(
            'SELECT pv.*, p.name AS product_name, p.sku_prefix, s.name AS spec_name, c.name AS color_name
             FROM product_variants pv
             INNER JOIN products p ON pv.product_id = p.id
             INNER JOIN sizes s ON pv.size_id = s.id
             INNER JOIN colors c ON pv.color_id = c.id
             ORDER BY p.name ASC, s.sort_order ASC'
        );
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT pv.*, p.name AS product_name, p.slug AS product_slug, p.price AS base_price,
                    p.discount_price, p.promo_start, p.promo_end, p.weight_gram, p.main_image, p.is_active,
                    s.name AS spec_name, c.name AS color_name
             FROM product_variants pv
             INNER JOIN products p ON pv.product_id = p.id
             INNER JOIN sizes s ON pv.size_id = s.id
             INNER JOIN colors c ON pv.color_id = c.id
             WHERE pv.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findForUpdate(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT pv.*, p.name AS product_name, p.price AS base_price,
                    p.discount_price, p.promo_start, p.promo_end, p.weight_gram, p.is_active,
                    s.name AS spec_name, c.name AS color_name
             FROM product_variants pv
             INNER JOIN products p ON pv.product_id = p.id
             INNER JOIN sizes s ON pv.size_id = s.id
             INNER JOIN colors c ON pv.color_id = c.id
             WHERE pv.id = :id LIMIT 1 FOR UPDATE'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO product_variants (product_id, size_id, color_id, sku, additional_price, stock)
             VALUES (:product_id, :size_id, :color_id, :sku, :additional_price, :stock)'
        );
        $stmt->execute([
            'product_id' => (int) $data['product_id'],
            'size_id' => (int) $data['size_id'],
            'color_id' => (int) $data['color_id'],
            'sku' => strtoupper(trim($data['sku'])),
            'additional_price' => (float) ($data['additional_price'] ?? 0),
            'stock' => (int) ($data['stock'] ?? 0),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateStock(int $id, int $newStock): bool
    {
        $stmt = $this->db->prepare('UPDATE product_variants SET stock = :stock WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'stock' => max(0, $newStock),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM product_variants WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}