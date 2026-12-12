<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Wishlist
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT w.id AS wishlist_id, w.created_at AS saved_at,
                    p.*, c.name AS category_name, b.name AS brand_name,
                    (SELECT COALESCE(SUM(pv.stock), 0) FROM product_variants pv WHERE pv.product_id = p.id) AS total_stock
             FROM wishlists w
             INNER JOIN products p ON w.product_id = p.id
             INNER JOIN categories c ON p.category_id = c.id
             INNER JOIN brands b ON p.brand_id = b.id
             WHERE w.user_id = :user_id AND p.is_active = 1
             ORDER BY w.created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function isWishlisted(int $userId, int $productId): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM wishlists WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->execute(['user_id' => $userId, 'product_id' => $productId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function toggle(int $userId, int $productId): bool
    {
        if ($this->isWishlisted($userId, $productId)) {
            $del = $this->db->prepare('DELETE FROM wishlists WHERE user_id = :user_id AND product_id = :product_id');
            $del->execute(['user_id' => $userId, 'product_id' => $productId]);
            return false; // dihapus
        }

        $ins = $this->db->prepare('INSERT INTO wishlists (user_id, product_id) VALUES (:user_id, :product_id)');
        $ins->execute(['user_id' => $userId, 'product_id' => $productId]);
        return true; // ditambahkan
    }
}