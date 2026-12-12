<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Review
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getByProduct(int $productId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, u.name AS customer_name
             FROM reviews r
             INNER JOIN users u ON r.user_id = u.id
             WHERE r.product_id = :product_id
             ORDER BY r.created_at DESC'
        );
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll();
    }

    public function hasReviewed(int $orderId, int $productId, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM reviews WHERE order_id = :order_id AND product_id = :product_id AND user_id = :user_id'
        );
        $stmt->execute([
            'order_id' => $orderId,
            'product_id' => $productId,
            'user_id' => $userId,
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(int $orderId, int $productId, int $userId, int $rating, string $comment): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO reviews (order_id, product_id, user_id, rating, comment)
             VALUES (:order_id, :product_id, :user_id, :rating, :comment)'
        );
        $stmt->execute([
            'order_id' => $orderId,
            'product_id' => $productId,
            'user_id' => $userId,
            'rating' => max(1, min(5, $rating)),
            'comment' => trim($comment),
        ]);
        return (int) $this->db->lastInsertId();
    }
}