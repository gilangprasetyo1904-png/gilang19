<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;
use RuntimeException;

class Inventory
{
    private PDO $db;
    private ProductVariant $variantModel;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->variantModel = new ProductVariant();
    }

    public function recordMovement(
        int $variantId,
        string $type,
        int $quantity,
        ?int $userId = null,
        ?string $referenceCode = null,
        ?string $notes = null
    ): void {
        $variant = $this->variantModel->findForUpdate($variantId);
        if ($variant === null) {
            throw new RuntimeException('Varian produk tidak ditemukan.');
        }

        $stockBefore = (int) $variant['stock'];

        if ($type === 'in') {
            $stockAfter = $stockBefore + abs($quantity);
        } elseif ($type === 'out') {
            if ($stockBefore < abs($quantity)) {
                throw new RuntimeException("Stok tidak mencukupi untuk {$variant['product_name']} ({$variant['spec_name']} - {$variant['color_name']}).");
            }
            $stockAfter = $stockBefore - abs($quantity);
        } else {
            $stockAfter = max(0, $quantity);
        }

        $this->variantModel->updateStock($variantId, $stockAfter);

        $stmt = $this->db->prepare(
            'INSERT INTO stock_movements (product_variant_id, user_id, type, quantity, stock_before, stock_after, reference_code, notes)
             VALUES (:variant_id, :user_id, :type, :quantity, :stock_before, :stock_after, :reference_code, :notes)'
        );
        $stmt->execute([
            'variant_id' => $variantId,
            'user_id' => $userId,
            'type' => $type,
            'quantity' => abs($quantity),
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'reference_code' => $referenceCode,
            'notes' => $notes,
        ]);
    }

    public function getMovements(int $limit = 100): array
    {
        $stmt = $this->db->prepare(
            'SELECT sm.*, pv.sku, p.name AS product_name, s.name AS spec_name, c.name AS color_name, u.name AS actor_name
             FROM stock_movements sm
             INNER JOIN product_variants pv ON sm.product_variant_id = pv.id
             INNER JOIN products p ON pv.product_id = p.id
             INNER JOIN sizes s ON pv.size_id = s.id
             INNER JOIN colors c ON pv.color_id = c.id
             LEFT JOIN users u ON sm.user_id = u.id
             ORDER BY sm.created_at DESC, sm.id DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getLowStockVariants(int $threshold = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT pv.*, p.name AS product_name, s.name AS spec_name, c.name AS color_name
             FROM product_variants pv
             INNER JOIN products p ON pv.product_id = p.id
             INNER JOIN sizes s ON pv.size_id = s.id
             INNER JOIN colors c ON pv.color_id = c.id
             WHERE pv.stock <= :threshold AND p.is_active = 1
             ORDER BY pv.stock ASC'
        );
        $stmt->execute(['threshold' => $threshold]);
        return $stmt->fetchAll();
    }
}