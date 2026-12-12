<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Security;
use App\Core\Session;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Shipment;
use App\Services\OrderService;
use RuntimeException;

class CustomerOrderController extends Controller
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
        $userId = (int) auth_user()['id'];
        $orders = $this->orderModel->getByUser($userId);

        $this->view('customer/orders', [
            'title' => 'Pesanan Saya — TOKO GILANG',
            'orders' => $orders,
        ]);
    }

    public function detail(string $orderNumber): void
    {
        $userId = (int) auth_user()['id'];
        $order = $this->orderModel->findByOrderNumber($orderNumber, $userId);

        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pesanan');
        }

        $orderId = (int) $order['id'];
        $items = $this->orderModel->getItems($orderId);
        $payment = (new Payment())->findByOrder($orderId);
        $shipment = (new Shipment())->findByOrder($orderId);
        $reviewModel = new Review();

        $reviewedProductIds = [];
        foreach ($items as &$item) {
            $isReviewed = $reviewModel->hasReviewed($orderId, (int) $item['product_id'], $userId);
            $item['already_reviewed'] = $isReviewed;
            if ($isReviewed) {
                $reviewedProductIds[] = (int) $item['product_id'];
            }
        }
        unset($item);

        // Ambil riwayat status pesanan
        $histories = [];
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare('SELECT * FROM order_status_histories WHERE order_id = :order_id ORDER BY created_at ASC, id ASC');
            $stmt->execute(['order_id' => $orderId]);
            $histories = $stmt->fetchAll() ?: [];
        } catch (\Throwable $e) {
            $histories = [];
        }

        if (empty($histories)) {
            $histories = [[
                'status' => $order['status'],
                'notes' => 'Pesanan dibuat',
                'created_at' => $order['created_at'],
            ]];
        }

        $this->view('customer/order_detail', [
            'title' => 'Detail Pesanan #' . $order['order_number'] . ' — TOKO GILANG',
            'order' => $order,
            'items' => $items,
            'payment' => $payment,
            'shipment' => $shipment,
            'histories' => $histories,
            'reviewedProductIds' => $reviewedProductIds,
        ]);
    }

    public function invoice(string $orderNumber): void
    {
        $userId = (int) auth_user()['id'];
        $order = $this->orderModel->findByOrderNumber($orderNumber, $userId);

        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pesanan');
        }

        $items = $this->orderModel->getItems((int) $order['id']);
        $payment = (new Payment())->findByOrder((int) $order['id']);
        $shipment = (new Shipment())->findByOrder((int) $order['id']);

        $this->view('orders/invoice', [
            'order' => $order,
            'items' => $items,
            'payment' => $payment,
            'shipment' => $shipment,
        ], null);
    }

    public function uploadPayment(string $orderNumber): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];
        $order = $this->orderModel->findByOrderNumber($orderNumber, $userId);

        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pesanan');
        }

        try {
            if (empty($_FILES['proof_image']['name'])) {
                throw new RuntimeException('Silakan pilih file foto bukti transfer.');
            }

            $proofPath = Security::uploadImage($_FILES['proof_image'], 'payments', 2097152);
            $this->orderService->submitPaymentProof((int) $order['id'], $userId, [
                'sender_name' => trim((string) ($_POST['sender_name'] ?? '')),
                'sender_bank' => trim((string) ($_POST['sender_bank'] ?? '')),
                'amount_paid' => (float) ($_POST['amount_paid'] ?? $order['grand_total']),
                'proof_image' => $proofPath,
            ]);

            Session::flash('success', 'Bukti pembayaran berhasil dikirim. Tim kami akan segera melakukan verifikasi.');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('pesanan/' . $orderNumber);
    }

    public function cancel(string $orderNumber): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];
        $order = $this->orderModel->findByOrderNumber($orderNumber, $userId);

        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pesanan');
        }

        try {
            $reason = trim((string) ($_POST['cancel_reason'] ?? 'Dibatalkan oleh pelanggan'));
            $this->orderService->cancelOrder((int) $order['id'], $userId, $reason);
            Session::flash('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('pesanan/' . $orderNumber);
    }

    public function confirmReceived(string $orderNumber): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];
        $order = $this->orderModel->findByOrderNumber($orderNumber, $userId);

        if (!$order) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pesanan');
        }

        try {
            $this->orderService->completeOrder((int) $order['id'], $userId);
            Session::flash('success', 'Terima kasih! Pesanan telah ditandai selesai. Silakan beri ulasan produk.');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('pesanan/' . $orderNumber);
    }

    public function storeReview(?string $orderNumber = null): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $order = $orderNumber !== null
            ? $this->orderModel->findByOrderNumber($orderNumber, $userId)
            : ($orderId > 0 ? $this->orderModel->find($orderId) : null);

        if (!$order || (int) $order['user_id'] !== $userId || $order['status'] !== 'completed') {
            Session::flash('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
            $this->redirect('pesanan');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
        $comment = trim((string) ($_POST['comment'] ?? ''));

        $reviewModel = new Review();
        if ($productId > 0 && !$reviewModel->hasReviewed((int) $order['id'], $productId, $userId)) {
            $reviewModel->create([
                'user_id' => $userId,
                'product_id' => $productId,
                'order_id' => (int) $order['id'],
                'rating' => $rating,
                'comment' => $comment,
            ]);
            Session::flash('success', 'Ulasan Anda berhasil disimpan. Terima kasih!');
        }

        $this->redirect('pesanan/' . $order['order_number']);
    }
}