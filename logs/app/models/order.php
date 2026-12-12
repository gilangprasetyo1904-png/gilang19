<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Order
{
    private PDO $db;
    private ?array $orderColumns = null;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    private function getOrderColumns(): array
    {
        if ($this->orderColumns === null) {
            $stmt = $this->db->query('DESCRIBE orders');
            $this->orderColumns = array_column($stmt->fetchAll(), 'Field');
        }
        return $this->orderColumns;
    }

    private function enrichOrderFields(array $row): array
    {
        // 1. Pastikan field metode pembayaran selalu tersedia
        $bankName = $row['bank_name'] ?? $row['method_name'] ?? $row['title'] ?? 'Transfer Bank';
        $row['bank_name'] = $bankName;
        $row['payment_method_name'] = $bankName;
        $row['account_number'] = $row['account_number'] ?? $row['no_rekening'] ?? $row['account_no'] ?? '-';
        $row['account_holder'] = $row['account_holder'] ?? $row['account_name'] ?? $row['atas_nama'] ?? 'TOKO GILANG';

        // 2. Jika ada shipping_method_id di tabel orders, ambil info kurir dari shipping_methods
        if (!empty($row['shipping_method_id']) && (empty($row['courier_name']) || empty($row['service_name']))) {
            try {
                $stmt = $this->db->prepare('SELECT * FROM shipping_methods WHERE id = :id LIMIT 1');
                $stmt->execute(['id' => (int) $row['shipping_method_id']]);
                $sm = $stmt->fetch();
                if ($sm) {
                    $row['courier_name'] = $row['courier_name'] ?? $sm['courier_name'] ?? $sm['courier'] ?? $sm['name'] ?? 'Kurir Reguler';
                    $row['service_name'] = $row['service_name'] ?? $sm['service_name'] ?? $sm['service'] ?? $sm['description'] ?? 'Reguler';
                }
            } catch (\Throwable $e) {
                // Abaikan jika tabel shipping_methods memiliki struktur berbeda
            }
        }

        // 3. Fallback default agar tidak pernah muncul Undefined array key di View
        $row['courier_name'] = $row['courier_name'] ?? $row['courier'] ?? 'Kurir Reguler';
        $row['service_name'] = $row['service_name'] ?? $row['shipping_service'] ?? 'Reguler';

        return $row;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT pm.*, o.*, u.name AS customer_name, u.email AS customer_email
             FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
             WHERE o.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->enrichOrderFields($row) : null;
    }

    public function findByOrderNumber(string $orderNumber, ?int $userId = null): ?array
    {
        $sql = 'SELECT pm.*, o.*, u.name AS customer_name, u.email AS customer_email
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
                WHERE o.order_number = :order_number';
        $params = ['order_number' => $orderNumber];

        if ($userId !== null) {
            $sql .= ' AND o.user_id = :user_id';
            $params['user_id'] = $userId;
        }

        $sql .= ' LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ? $this->enrichOrderFields($row) : null;
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT o.*,
                    (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS total_items
             FROM orders o
             WHERE o.user_id = :user_id
             ORDER BY o.created_at DESC, o.id DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll() ?: [];
        return array_map([$this, 'enrichOrderFields'], $rows);
    }

    public function getAllForAdmin(string $status = '', string $search = ''): array
    {
        $sql = 'SELECT pm.*, o.*, u.name AS customer_name, u.email AS customer_email,
                       (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS total_items
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
                WHERE 1=1';
        $params = [];

        if ($status !== '') {
            $sql .= ' AND o.status = :status';
            $params['status'] = $status;
        }

        if ($search !== '') {
            $sql .= ' AND (o.order_number LIKE :q_num OR u.name LIKE :q_user OR o.recipient_name LIKE :q_rec)';
            $like = '%' . $search . '%';
            $params['q_num'] = $like;
            $params['q_user'] = $like;
            $params['q_rec'] = $like;
        }

        $sql .= ' ORDER BY o.created_at DESC, o.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll() ?: [];
        return array_map([$this, 'enrichOrderFields'], $rows);
    }

    public function getItems(int $orderId): array
    {
        $stmt = $this->db->prepare(
            'SELECT oi.*, p.slug AS product_slug,
                    (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = oi.product_id ORDER BY pi.id ASC LIMIT 1) AS product_image
             FROM order_items oi
             LEFT JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = :order_id
             ORDER BY oi.id ASC'
        );
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll() ?: [];
    }

    public function create(array $data): int
    {
        $existingCols = $this->getOrderColumns();
        $now = date('Y-m-d H:i:s');

        $rawFields = [
            'user_id' => (int) $data['user_id'],
            'order_number' => $data['order_number'],
            'recipient_name' => $data['recipient_name'],
            'recipient_phone' => $data['recipient_phone'],
            'shipping_address' => $data['shipping_address'],
            'shipping_city' => $data['shipping_city'] ?? '',
            'shipping_postal_code' => $data['shipping_postal_code'] ?? '',
            'shipping_method_id' => !empty($data['shipping_method_id']) ? (int) $data['shipping_method_id'] : null,
            'courier_name' => $data['courier_name'] ?? 'Reguler',
            'service_name' => $data['service_name'] ?? 'Reguler',
            'shipping_cost' => (float) ($data['shipping_cost'] ?? 0),
            'payment_method_id' => !empty($data['payment_method_id']) ? (int) $data['payment_method_id'] : null,
            'coupon_id' => !empty($data['coupon_id']) ? (int) $data['coupon_id'] : null,
            'coupon_code' => !empty($data['coupon_code']) ? $data['coupon_code'] : null,
            'subtotal' => (float) $data['subtotal'],
            'discount_amount' => (float) ($data['discount_amount'] ?? 0),
            'grand_total' => (float) $data['grand_total'],
            'notes' => !empty($data['notes']) ? $data['notes'] : null,
            'status' => $data['status'] ?? 'pending_payment',
            'created_at' => $now,
            'updated_at' => $now,
        ];

        $fields = array_filter(
            $rawFields,
            static fn ($key): bool => in_array($key, $existingCols, true),
            ARRAY_FILTER_USE_KEY
        );

        $cols = array_keys($fields);
        $placeholders = array_map(static fn (string $c): string => ':' . $c, $cols);
        $sql = 'INSERT INTO orders (' . implode(', ', $cols) . ') VALUES (' . implode(', ', $placeholders) . ')';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($fields);

        return (int) $this->db->lastInsertId();
    }

    public function addItem(array $item): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO order_items (
                order_id, product_id, product_variant_id,
                product_name, variant_label, sku, price, quantity, subtotal
             ) VALUES (
                :order_id, :product_id, :product_variant_id,
                :product_name, :variant_label, :sku, :price, :quantity, :subtotal
             )'
        );

        $stmt->execute([
            'order_id' => (int) $item['order_id'],
            'product_id' => (int) $item['product_id'],
            'product_variant_id' => !empty($item['product_variant_id']) ? (int) $item['product_variant_id'] : null,
            'product_name' => $item['product_name'],
            'variant_label' => $item['variant_label'] ?? null,
            'sku' => $item['sku'] ?? null,
            'price' => (float) $item['price'],
            'quantity' => (int) $item['quantity'],
            'subtotal' => (float) $item['subtotal'],
        ]);

        return (int) $this->db->lastInsertId();
    }
}