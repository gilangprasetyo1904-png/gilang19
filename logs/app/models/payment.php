<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Payment
{
    private PDO $db;
    private ?array $columns = null;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    private function getTableColumns(string $table = 'payments'): array
    {
        if ($table === 'payments' && $this->columns !== null) {
            return $this->columns;
        }
        $stmt = $this->db->query("DESCRIBE {$table}");
        $cols = array_column($stmt->fetchAll(), 'Field');
        if ($table === 'payments') {
            $this->columns = $cols;
        }
        return $cols;
    }

    private function filterExistingColumns(array $payload, string $table = 'payments'): array
    {
        $existing = $this->getTableColumns($table);
        return array_filter(
            $payload,
            static fn ($key): bool => in_array($key, $existing, true),
            ARRAY_FILTER_USE_KEY
        );
    }

    public function getAllMethods(bool $onlyActive = true): array
    {
        $cols = $this->getTableColumns('payment_methods');
        $sql = 'SELECT * FROM payment_methods';
        if ($onlyActive && in_array('is_active', $cols, true)) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY id ASC';

        return $this->db->query($sql)->fetchAll() ?: [];
    }

    public function getActiveMethods(): array
    {
        return $this->getAllMethods(true);
    }

    public function findMethod(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM payment_methods WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM payments WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByOrder(int $orderId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, pm.bank_name, pm.account_number, pm.account_holder,
                    COALESCE(pm.bank_name, "Transfer Bank") AS payment_method_name
             FROM payments p
             INNER JOIN orders o ON p.order_id = o.id
             LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
             WHERE p.order_id = :order_id
             ORDER BY p.id DESC LIMIT 1'
        );
        $stmt->execute(['order_id' => $orderId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByOrderId(int $orderId): ?array
    {
        return $this->findByOrder($orderId);
    }

    public function create(array $data): int
    {
        $amount = (float) ($data['amount_paid'] ?? $data['amount'] ?? 0);
        $fields = $this->filterExistingColumns([
            'order_id' => (int) $data['order_id'],
            'payment_method_id' => !empty($data['payment_method_id']) ? (int) $data['payment_method_id'] : null,
            'amount_paid' => $amount,
            'amount' => $amount,
            'status' => $data['status'] ?? 'unpaid',
        ]);

        $cols = array_keys($fields);
        $placeholders = array_map(static fn (string $c): string => ':' . $c, $cols);

        $sql = 'INSERT INTO payments (' . implode(', ', $cols) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($fields);

        return (int) $this->db->lastInsertId();
    }

    public function createInitial(int|array $orderIdOrData, float $amount = 0.0, ?int $paymentMethodId = null): int
    {
        if (is_array($orderIdOrData)) {
            return $this->create($orderIdOrData);
        }

        return $this->create([
            'order_id' => $orderIdOrData,
            'payment_method_id' => $paymentMethodId,
            'amount_paid' => $amount,
            'amount' => $amount,
            'status' => 'unpaid',
        ]);
    }

    public function submitProof(int $orderId, array $data): bool
    {
        $existing = $this->findByOrder($orderId);
        $now = date('Y-m-d H:i:s');

        $rawFields = [
            'sender_name' => trim((string) ($data['sender_name'] ?? '')),
            'account_name' => trim((string) ($data['sender_name'] ?? '')),
            'sender_bank' => trim((string) ($data['sender_bank'] ?? '')),
            'bank_name' => trim((string) ($data['sender_bank'] ?? '')),
            'amount_paid' => (float) ($data['amount_paid'] ?? 0),
            'amount' => (float) ($data['amount_paid'] ?? 0),
            'proof_image' => $data['proof_image'],
            'proof_file' => $data['proof_image'],
            'payment_proof' => $data['proof_image'],
            'status' => 'waiting_verification',
            'paid_at' => $now,
            'uploaded_at' => $now,
            'admin_notes' => null,
            'notes' => null,
        ];

        $fields = $this->filterExistingColumns($rawFields);

        if ($existing) {
            $sets = [];
            foreach (array_keys($fields) as $col) {
                $sets[] = "{$col} = :{$col}";
            }
            $fields['id'] = (int) $existing['id'];
            $sql = 'UPDATE payments SET ' . implode(', ', $sets) . ' WHERE id = :id';
            return $this->db->prepare($sql)->execute($fields);
        }

        $fields['order_id'] = $orderId;
        $cols = array_keys($fields);
        $placeholders = array_map(static fn (string $c): string => ':' . $c, $cols);
        $sql = 'INSERT INTO payments (' . implode(', ', $cols) . ') VALUES (' . implode(', ', $placeholders) . ')';
        return $this->db->prepare($sql)->execute($fields);
    }

    public function verify(int $orderId, int $verifiedBy, string $notes = ''): bool
    {
        $now = date('Y-m-d H:i:s');
        $fields = $this->filterExistingColumns([
            'status' => 'verified',
            'verified_by' => $verifiedBy,
            'verified_at' => $now,
            'admin_notes' => $notes !== '' ? $notes : null,
            'notes' => $notes !== '' ? $notes : null,
        ]);

        $sets = [];
        foreach (array_keys($fields) as $col) {
            $sets[] = "{$col} = :{$col}";
        }
        $fields['order_id'] = $orderId;

        $sql = 'UPDATE payments SET ' . implode(', ', $sets) . ' WHERE order_id = :order_id';
        return $this->db->prepare($sql)->execute($fields);
    }

    public function reject(int $orderId, string $notes = ''): bool
    {
        $msg = $notes !== '' ? $notes : 'Bukti pembayaran ditolak oleh admin.';
        $fields = $this->filterExistingColumns([
            'status' => 'rejected',
            'admin_notes' => $msg,
            'notes' => $msg,
        ]);

        $sets = [];
        foreach (array_keys($fields) as $col) {
            $sets[] = "{$col} = :{$col}";
        }
        $fields['order_id'] = $orderId;

        $sql = 'UPDATE payments SET ' . implode(', ', $sets) . ' WHERE order_id = :order_id';
        return $this->db->prepare($sql)->execute($fields);
    }
}