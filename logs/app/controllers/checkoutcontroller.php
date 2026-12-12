<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\Shipment;
use App\Services\CartService;
use App\Services\CheckoutService;
use Throwable;

class CheckoutController extends Controller
{
    private CartService $cartService;
    private CheckoutService $checkoutService;

    public function __construct()
    {
        $this->cartService = new CartService();
        $this->checkoutService = new CheckoutService();
    }

    public function index(): void
    {
        if (is_admin()) {
            Session::flash('error', 'Akun Administrator tidak dapat melakukan checkout.');
            $this->redirect('admin/dashboard');
        }

        $userId = (int) auth_user()['id'];
        $cart = $this->cartService->getCartSummary();

        if (empty($cart['items'])) {
            Session::flash('error', 'Keranjang belanja Anda kosong. Silakan pilih produk terlebih dahulu.');
            $this->redirect('katalog');
        }

        $addresses = (new Address())->getByUser($userId);
        $shippingMethods = (new Shipment())->getAllMethods(true);
        $paymentMethods = (new Payment())->getAllMethods(true);

        // Hitung estimasi ongkir untuk setiap kurir
        foreach ($shippingMethods as &$sm) {
            $sm['calculated_cost'] = $this->checkoutService->calculateShippingCost(
                (int) $cart['total_weight_gram'],
                (float) $sm['cost_per_kg']
            );
        }
        unset($sm);

        // Cek pratinjau kupon jika pengguna menekan tombol cek kupon
        $couponCode = trim((string) ($_GET['coupon'] ?? ''));
        $appliedCoupon = null;
        if ($couponCode !== '') {
            $appliedCoupon = (new Coupon())->validateForSubtotal($couponCode, (float) $cart['subtotal']);
            if ($appliedCoupon === null) {
                Session::flash('error', 'Kode kupon "' . e($couponCode) . '" tidak valid atau belum memenuhi syarat minimal belanja.');
            }
        }

        $this->view('checkout/index', [
            'title' => 'Checkout Pesanan — TOKO GILANG',
            'cart' => $cart,
            'addresses' => $addresses,
            'shippingMethods' => $shippingMethods,
            'paymentMethods' => $paymentMethods,
            'appliedCoupon' => $appliedCoupon,
            'couponCode' => $couponCode,
        ]);
    }

    public function process(): void
    {
        $this->verifyCsrfOrAbort();

        if (is_admin()) {
            $this->redirect('admin/dashboard');
        }

        $userId = (int) auth_user()['id'];

        try {
            $orderNumber = $this->checkoutService->placeOrder($userId, $_POST);
            Session::flash('success', "Pesanan #{$orderNumber} berhasil dibuat! Silakan selesaikan pembayaran.");
            $this->redirect('pesanan/' . $orderNumber);
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
            $this->redirect('checkout');
        }
    }
}