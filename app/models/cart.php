<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Cart
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getOrCreateCartId(int $userId): int
    {
        $stmt = $this->db->prepare('SELECT id FROM carts WHERE user_id = :user_id LIMIT 1');
        $stmt->execute(['user_id' => $userId]);
        $cartId = $stmt->fetchColumn();

        if ($cartId !== false) {
            return (int) $cartId;
        }

        $ins = $this->db->prepare('INSERT INTO carts (user_id) VALUES (:user_id)');
        $ins->execute(['user_id' => $userId]);
        return (int) $this->db->lastInsertId();
    }

    public function getItems(int $userId): array
    {
        $cartId = $this->getOrCreateCartId($userId);
        $stmt = $this->db->prepare(
            'SELECT ci.id AS cart_item_id, ci.product_variant_id, ci.quantity,
                    pv.sku, pv.additional_price, pv.stock,
                    p.id AS product_id, p.name AS product_name, p.slug AS product_slug,
                    p.price, p.discount_price, p.promo_start, p.promo_end,
                    p.weight_gram, p.main_image, p.is_active,
                    s.name AS spec_name, c.name AS color_name
             FROM cart_items ci
             INNER JOIN product_variants pv ON ci.product_variant_id = pv.id
             INNER JOIN products p ON pv.product_id = p.id
             INNER JOIN sizes s ON pv.size_id = s.id
             INNER JOIN colors c ON pv.color_id = c.id
             WHERE ci.cart_id = :cart_id
             ORDER BY ci.created_at DESC'
        );
        $stmt->execute(['cart_id' => $cartId]);
        return $stmt->fetchAll();
    }

    public function addOrIncrementItem(int $userId, int $variantId, int $quantity, int $maxStock): void
    {
        $cartId = $this->getOrCreateCartId($userId);

        $stmt = $this->db->prepare(
            'SELECT id, quantity FROM cart_items WHERE cart_id = :cart_id AND product_variant_id = :variant_id LIMIT 1'
        );
        $stmt->execute([
            'cart_id' => $cartId,
            'variant_id' => $variantId,
        ]);
        $existing = $stmt->fetch();

        if ($existing) {
            $newQty = min($maxStock, (int) $existing['quantity'] + $quantity);
            $upd = $this->db->prepare('UPDATE cart_items SET quantity = :qty WHERE id = :id');
            $upd->execute(['qty' => max(1, $newQty), 'id' => $existing['id']]);
        } else {
            $ins = $this->db->prepare(
                'INSERT INTO cart_items (cart_id, product_variant_id, quantity) VALUES (:cart_id, :variant_id, :qty)'
            );
            $ins->execute([
                'cart_id' => $cartId,
                'variant_id' => $variantId,
                'qty' => max(1, min($maxStock, $quantity)),
            ]);
        }
    }

    public function updateQuantity(int $userId, int $variantId, int $quantity, int $maxStock): void
    {
        $cartId = $this->getOrCreateCartId($userId);
        if ($quantity <= 0) {
            $this->removeItem($userId, $variantId);
            return;
        }

        $stmt = $this->db->prepare(
            'UPDATE cart_items SET quantity = :qty WHERE cart_id = :cart_id AND product_variant_id = :variant_id'
        );
        $stmt->execute([
            'qty' => min($maxStock, $quantity),
            'cart_id' => $cartId,
            'variant_id' => $variantId,
        ]);
    }

    public function removeItem(int $userId, int $variantId): void
    {
        $cartId = $this->getOrCreateCartId($userId);
        $stmt = $this->db->prepare(
            'DELETE FROM cart_items WHERE cart_id = :cart_id AND product_variant_id = :variant_id'
        );
        $stmt->execute([
            'cart_id' => $cartId,
            'variant_id' => $variantId,
        ]);
    }

    public function clear(int $userId): void
    {
        $cartId = $this->getOrCreateCartId($userId);
        $stmt = $this->db->prepare('DELETE FROM cart_items WHERE cart_id = :cart_id');
        $stmt->execute(['cart_id' => $cartId]);
    }
}