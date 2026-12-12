<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Address
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM addresses WHERE user_id = :user_id ORDER BY is_primary DESC, id DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function findByIdAndUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM addresses WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $userId, array $data): int
    {
        $existing = $this->getByUser($userId);
        $isPrimary = empty($existing) || !empty($data['is_primary']) ? 1 : 0;

        if ($isPrimary === 1) {
            $this->clearPrimary($userId);
        }

        $stmt = $this->db->prepare(
            'INSERT INTO addresses (user_id, label, recipient_name, phone, address_line, city, province, postal_code, is_primary)
             VALUES (:user_id, :label, :recipient_name, :phone, :address_line, :city, :province, :postal_code, :is_primary)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'label' => trim($data['label'] ?? 'Rumah'),
            'recipient_name' => trim($data['recipient_name']),
            'phone' => trim($data['phone']),
            'address_line' => trim($data['address_line']),
            'city' => trim($data['city']),
            'province' => trim($data['province']),
            'postal_code' => trim($data['postal_code']),
            'is_primary' => $isPrimary,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function setPrimary(int $id, int $userId): bool
    {
        $this->clearPrimary($userId);
        $stmt = $this->db->prepare(
            'UPDATE addresses SET is_primary = 1 WHERE id = :id AND user_id = :user_id'
        );
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM addresses WHERE id = :id AND user_id = :user_id'
        );
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    private function clearPrimary(int $userId): void
    {
        $stmt = $this->db->prepare('UPDATE addresses SET is_primary = 0 WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
    }
}