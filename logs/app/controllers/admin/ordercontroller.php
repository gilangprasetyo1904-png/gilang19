<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipment;
use App\Services\OrderService;
use RuntimeException;
use Throwable;

class OrderController extends Controller
{
    private Order $orderModel;
    private OrderService $orderService;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->orderService = new OrderService();
    }

    public function index(): void
    {
        $status = trim((string) ($_GET['status'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ''));

        $orders = $this->orderModel->getAllForAdmin($status, $search);

        $this->view('admin/orders/index', [
            'title' => 'Kelola Pesanan — Admin TOKO GILANG',
            'orders' => $orders,
            'currentStatus' => $status,
            'search' => $search,
        ], 'admin');
    }

    public function show(string $id): void
    {
        $orderId = (int) $id;
        $order = $this->orderModel->find($orderId);

        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('admin/pesanan');
        }

        $items = $this->orderModel->getItems($orderId);
        $payment = (new Payment())->findByOrder($orderId);
        $shipment = (new Shipment())->findByOrder($orderId);

        // Ambil riwayat status pesanan
        $histories = [];
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare('SELECT * FROM order_status_histories WHERE order_id = :order_id ORDER BY created_at ASC, id ASC');
            $stmt->execute(['order_id' => $orderId]);
            $histories = $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            $histories = [];
        }

        if (empty($histories)) {
            $histories = [[
                'status' => $order['status'],
                'notes' => 'Pesanan dibuat',
                'created_at' => $order['created_at'],
            ]];
        }

        $this->view('admin/orders/detail', [
            'title' => 'Detail Pesanan #' . $order['order_number'] . ' — Admin TOKO GILANG',
            'order' => $order,
            'items' => $items,
            'payment' => $payment,
            'shipment' => $shipment,
            'histories' => $histories,
        ], 'admin');
    }

    public function invoice(string $id): void
    {
        $orderId = (int) $id;
        $order = $this->orderModel->find($orderId);

        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('admin/pesanan');
        }

        $items = $this->orderModel->getItems($orderId);
        $payment = (new Payment())->findByOrder($orderId);
        $shipment = (new Shipment())->findByOrder($orderId);

        $this->view('orders/invoice', [
            'order' => $order,
            'items' => $items,
            'payment' => $payment,
            'shipment' => $shipment,
        ], null);
    }

    public function verifyPayment(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $orderId = (int) $id;
        $action = (string) ($_POST['action'] ?? 'verify');
        $adminNotes = trim((string) ($_POST['admin_notes'] ?? ''));

        try {
            if ($action === 'reject') {
                $this->orderService->rejectPayment($orderId, $adminNotes !== '' ? $adminNotes : 'Bukti pembayaran ditolak oleh admin.');
                Session::flash('success', 'Pembayaran ditolak dan pelanggan diminta mengunggah ulang bukti bayar.');
            } else {
                $this->orderService->verifyPayment($orderId, (int) auth_user()['id'], $adminNotes);
                Session::flash('success', 'Pembayaran berhasil diverifikasi. Status pesanan diperbarui menjadi Sudah Dibayar.');
            }
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('admin/pesanan/' . $orderId);
    }

    public function updateStatus(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $orderId = (int) $id;
        $newStatus = trim((string) ($_POST['status'] ?? ''));

        try {
            $this->orderService->updateOrderStatus($orderId, $newStatus);
            Session::flash('success', 'Status pesanan berhasil diperbarui.');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('admin/pesanan/' . $orderId);
    }

    public function updateShipment(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $orderId = (int) $id;
        $trackingNumber = trim((string) ($_POST['tracking_number'] ?? ''));
        $courierNotes = trim((string) ($_POST['courier_notes'] ?? ''));

        try {
            if ($trackingNumber === '') {
                throw new RuntimeException('Nomor resi pengiriman wajib diisi.');
            }
            $this->orderService->shipOrder($orderId, $trackingNumber, $courierNotes);
            Session::flash('success', 'Nomor resi berhasil disimpan dan status pesanan diubah menjadi Dikirim.');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('admin/pesanan/' . $orderId);
    }
}