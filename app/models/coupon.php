<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Coupon
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM coupons ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function findByCode(string $code): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM coupons WHERE code = :code LIMIT 1');
        $stmt->execute(['code' => strtoupper(trim($code))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function validateForSubtotal(string $code, float $subtotal): ?array
    {
        $coupon = $this->findByCode($code);
        if (!$coupon || (int) $coupon['is_active'] !== 1) {
            return null;
        }

        $now = time();
        if (strtotime((string) $coupon['valid_from']) > $now || strtotime((string) $coupon['valid_until']) < $now) {
            return null;
        }

        if ((int) $coupon['used_count'] >= (int) $coupon['usage_limit']) {
            return null;
        }

        if ($subtotal < (float) $coupon['min_order_amount']) {
            return null;
        }

        $discount = 0.0;
        if ($coupon['discount_type'] === 'percent') {
            $discount = $subtotal * ((float) $coupon['discount_value'] / 100);
            if (!empty($coupon['max_discount_amount']) && $discount > (float) $coupon['max_discount_amount']) {
                $discount = (float) $coupon['max_discount_amount'];
            }
        } else {
            $discount = (float) $coupon['discount_value'];
        }

        $coupon['calculated_discount'] = min($subtotal, round($discount));
        return $coupon;
    }

    public function incrementUsage(string $code): void
    {
        $stmt = $this->db->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE code = :code');
        $stmt->execute(['code' => strtoupper(trim($code))]);
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO coupons (code, description, discount_type, discount_value, min_order_amount, max_discount_amount, usage_limit, valid_from, valid_until, is_active)
             VALUES (:code, :description, :discount_type, :discount_value, :min_order_amount, :max_discount_amount, :usage_limit, :valid_from, :valid_until, :is_active)'
        );
        $stmt->execute([
            'code' => strtoupper(trim($data['code'])),
            'description' => trim((string) ($data['description'] ?? '')),
            'discount_type' => $data['discount_type'],
            'discount_value' => (float) $data['discount_value'],
            'min_order_amount' => (float) ($data['min_order_amount'] ?? 0),
            'max_discount_amount' => !empty($data['max_discount_amount']) ? (float) $data['max_discount_amount'] : null,
            'usage_limit' => (int) ($data['usage_limit'] ?? 100),
            'valid_from' => $data['valid_from'],
            'valid_until' => $data['valid_until'],
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM coupons WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}