<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.name AS role, r.display_name AS role_display
             FROM users u
             INNER JOIN roles r ON u.role_id = r.id
             WHERE u.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.name AS role, r.display_name AS role_display
             FROM users u
             INNER JOIN roles r ON u.role_id = r.id
             WHERE u.email = :email LIMIT 1'
        );
        $stmt->execute(['email' => mb_strtolower(trim($email))]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (role_id, name, email, password, phone, is_active)
             VALUES (:role_id, :name, :email, :password, :phone, :is_active)'
        );
        $stmt->execute([
            'role_id' => $data['role_id'] ?? 2,
            'name' => trim($data['name']),
            'email' => mb_strtolower(trim($data['email'])),
            'password' => $data['password'],
            'phone' => trim((string) ($data['phone'] ?? '')),
            'is_active' => $data['is_active'] ?? 1,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET name = :name, phone = :phone WHERE id = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'name' => trim($data['name']),
            'phone' => trim((string) ($data['phone'] ?? '')),
        ]);
    }

    public function updatePassword(int $id, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'password' => $hashedPassword,
        ]);
    }

    public function getPermissions(int $roleId): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.name
             FROM permissions p
             INNER JOIN role_permissions rp ON p.id = rp.permission_id
             WHERE rp.role_id = :role_id'
        );
        $stmt->execute(['role_id' => $roleId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getAllCustomers(string $search = ''): array
    {
        $sql = 'SELECT u.*,
                       (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS total_orders,
                       (SELECT COALESCE(SUM(o.grand_total), 0) FROM orders o WHERE o.user_id = u.id AND o.status IN ("paid", "processing", "shipped", "completed")) AS total_spent
                FROM users u
                WHERE u.role_id = 2';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (u.name LIKE :search OR u.email LIKE :search OR u.phone LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY u.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function toggleActive(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE id = :id AND role_id = 2');
        return $stmt->execute(['id' => $id]);
    }
}