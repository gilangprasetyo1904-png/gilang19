<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipment;
use PDO;
use RuntimeException;
use Throwable;

class OrderService
{
    private PDO $db;
    private Order $orderModel;
    private Payment $paymentModel;
    private Shipment $shipmentModel;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->orderModel = new Order();
        $this->paymentModel = new Payment();
        $this->shipmentModel = new Shipment();
    }

    public function submitPaymentProof(int $orderId, int $userId, array $data): void
    {
        $order = $this->orderModel->find($orderId);
        if (!$order || (int) $order['user_id'] !== $userId) {
            throw new RuntimeException('Pesanan tidak ditemukan atau bukan milik Anda.');
        }

        $blockedStatuses = [
            'paid',
            'processing',
            'shipped',
            'completed',
            'cancelled',
            'dibayar',
            'diproses',
            'dikirim',
            'selesai',
            'dibatalkan',
        ];

        if (in_array(strtolower((string) $order['status']), $blockedStatuses, true)) {
            throw new RuntimeException('Status pesanan ini tidak dapat menerima unggahan bukti pembayaran.');
        }

        $this->db->beginTransaction();
        try {
            $this->paymentModel->submitProof($orderId, $data);

            $stmt = $this->db->prepare('UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id');
            $stmt->execute([
                'id' => $orderId,
                'status' => 'waiting_verification',
            ]);

            $this->logStatusHistory($orderId, 'waiting_verification', 'Pelanggan mengunggah bukti pembayaran.', $userId);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw new RuntimeException('Gagal menyimpan bukti pembayaran: ' . $e->getMessage());
        }
    }

    public function verifyPayment(int $orderId, int $adminId, string $notes = ''): void
    {
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $this->db->beginTransaction();
        try {
            $this->paymentModel->verify($orderId, $adminId, $notes);

            $stmt = $this->db->prepare('UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id');
            $stmt->execute([
                'id' => $orderId,
                'status' => 'paid',
            ]);

            $this->logStatusHistory($orderId, 'paid', $notes !== '' ? $notes : 'Pembayaran telah diverifikasi oleh admin.', $adminId);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw new RuntimeException('Gagal memverifikasi pembayaran: ' . $e->getMessage());
        }
    }

    public function rejectPayment(int $orderId, string $notes = ''): void
    {
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $this->db->beginTransaction();
        try {
            $this->paymentModel->reject($orderId, $notes);

            $stmt = $this->db->prepare('UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id');
            $stmt->execute([
                'id' => $orderId,
                'status' => 'pending_payment',
            ]);

            $this->logStatusHistory($orderId, 'pending_payment', $notes !== '' ? $notes : 'Bukti pembayaran ditolak, silakan unggah ulang.', null);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw new RuntimeException('Gagal menolak pembayaran: ' . $e->getMessage());
        }
    }

    public function updateOrderStatus(int $orderId, string $newStatus): void
    {
        $allowed = ['pending_payment', 'waiting_verification', 'paid', 'processing', 'shipped', 'completed', 'cancelled'];
        if (!in_array($newStatus, $allowed, true)) {
            throw new RuntimeException('Status pesanan tidak valid.');
        }

        $order = $this->orderModel->find($orderId);
        if (!$order) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $stmt = $this->db->prepare('UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            'id' => $orderId,
            'status' => $newStatus,
        ]);

        $this->logStatusHistory($orderId, $newStatus, 'Status pesanan diperbarui oleh admin menjadi ' . $newStatus . '.', null);
    }

    public function shipOrder(int $orderId, string $trackingNumber, string $courierNotes = ''): void
    {
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $this->db->beginTransaction();
        try {
            $existingShipment = $this->shipmentModel->findByOrder($orderId);
            if ($existingShipment) {
                $stmtShip = $this->db->prepare(
                    'UPDATE shipments SET tracking_number = :tracking_number, status = :status, shipped_at = NOW(), notes = :notes WHERE id = :id'
                );
                $stmtShip->execute([
                    'id' => (int) $existingShipment['id'],
                    'tracking_number' => $trackingNumber,
                    'status' => 'shipped',
                    'notes' => $courierNotes !== '' ? $courierNotes : null,
                ]);
            } else {
                $stmtShip = $this->db->prepare(
                    'INSERT INTO shipments (order_id, courier_name, tracking_number, status, shipped_at, notes)
                     VALUES (:order_id, :courier_name, :tracking_number, :status, NOW(), :notes)'
                );
                $stmtShip->execute([
                    'order_id' => $orderId,
                    'courier_name' => $order['courier_name'] ?? 'Kurir Reguler',
                    'tracking_number' => $trackingNumber,
                    'status' => 'shipped',
                    'notes' => $courierNotes !== '' ? $courierNotes : null,
                ]);
            }

            $stmtOrder = $this->db->prepare('UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id');
            $stmtOrder->execute([
                'id' => $orderId,
                'status' => 'shipped',
            ]);

            $this->logStatusHistory($orderId, 'shipped', 'Pesanan dikirim dengan nomor resi: ' . $trackingNumber, null);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw new RuntimeException('Gagal menyimpan informasi pengiriman: ' . $e->getMessage());
        }
    }

    public function cancelOrder(int $orderId, int $userId, string $reason = ''): void
    {
        $order = $this->orderModel->find($orderId);
        if (!$order || (int) $order['user_id'] !== $userId) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $blockedStatuses = [
            'paid',
            'processing',
            'shipped',
            'completed',
            'cancelled',
            'dibayar',
            'diproses',
            'dikirim',
            'selesai',
            'dibatalkan',
        ];

        if (in_array(strtolower((string) $order['status']), $blockedStatuses, true)) {
            throw new RuntimeException('Pesanan yang sudah diproses atau dikirim tidak dapat dibatalkan.');
        }

        $this->db->beginTransaction();
        try {
            $items = $this->orderModel->getItems($orderId);
            $stmtRestore = $this->db->prepare('UPDATE product_variants SET stock = stock + :qty WHERE id = :variant_id');
            foreach ($items as $item) {
                if (!empty($item['product_variant_id'])) {
                    $stmtRestore->execute([
                        'qty' => (int) $item['quantity'],
                        'variant_id' => (int) $item['product_variant_id'],
                    ]);
                }
            }

            $stmt = $this->db->prepare('UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id');
            $stmt->execute([
                'id' => $orderId,
                'status' => 'cancelled',
            ]);

            $cancelReason = $reason !== '' ? $reason : 'Dibatalkan oleh pelanggan';
            $this->logStatusHistory($orderId, 'cancelled', 'Dibatalkan: ' . $cancelReason, $userId);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw new RuntimeException('Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }

    public function completeOrder(int $orderId, int $userId): void
    {
        $order = $this->orderModel->find($orderId);
        if (!$order || (int) $order['user_id'] !== $userId) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        if (!in_array(strtolower((string) $order['status']), ['shipped', 'dikirim'], true)) {
            throw new RuntimeException('Hanya pesanan berstatus Dikirim yang dapat dikonfirmasi selesai.');
        }

        $stmt = $this->db->prepare('UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            'id' => $orderId,
            'status' => 'completed',
        ]);

        $this->logStatusHistory($orderId, 'completed', 'Pelanggan mengonfirmasi pesanan telah diterima.', $userId);
    }

    private function logStatusHistory(int $orderId, string $status, string $notes, ?int $createdBy): void
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO order_status_histories (order_id, status, notes, created_by, created_at)
                 VALUES (:order_id, :status, :notes, :created_by, NOW())'
            );
            $stmt->execute([
                'order_id' => $orderId,
                'status' => $status,
                'notes' => $notes,
                'created_by' => $createdBy,
            ]);
        } catch (Throwable $e) {
            // Abaikan jika struktur kolom berbeda agar transaksi utama tetap berjalan
        }
    }
}