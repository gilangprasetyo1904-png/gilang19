<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Shipment
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getByOrderId(int $orderId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM shipments WHERE order_id = :order_id LIMIT 1');
        $stmt->execute(['order_id' => $orderId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createInitial(int $orderId, string $courierName, string $serviceName): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO shipments (order_id, courier_name, service_name) VALUES (:order_id, :courier_name, :service_name)'
        );
        $stmt->execute([
            'order_id' => $orderId,
            'courier_name' => $courierName,
            'service_name' => $serviceName,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateTracking(int $orderId, string $trackingNumber): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE shipments SET tracking_number = :tracking_number, shipped_at = NOW() WHERE order_id = :order_id'
        );
        return $stmt->execute([
            'order_id' => $orderId,
            'tracking_number' => strtoupper(trim($trackingNumber)),
        ]);
    }

    public function markDelivered(int $orderId): bool
    {
        $stmt = $this->db->prepare('UPDATE shipments SET delivered_at = NOW() WHERE order_id = :order_id');
        return $stmt->execute(['order_id' => $orderId]);
    }

    public function getAllMethods(bool $onlyActive = false): array
    {
        $sql = 'SELECT * FROM shipping_methods';
        if ($onlyActive) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY courier_name ASC, cost_per_kg ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findMethod(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM shipping_methods WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createMethod(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO shipping_methods (courier_name, service_name, estimated_days, cost_per_kg, is_active)
             VALUES (:courier_name, :service_name, :estimated_days, :cost_per_kg, :is_active)'
        );
        $stmt->execute([
            'courier_name' => trim($data['courier_name']),
            'service_name' => trim($data['service_name']),
            'estimated_days' => trim($data['estimated_days']),
            'cost_per_kg' => (float) $data['cost_per_kg'],
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findByOrder(int $orderId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM shipments WHERE order_id = :order_id ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute(['order_id' => $orderId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}