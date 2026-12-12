<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Wishlist;
use App\Services\CartService;
use RuntimeException;

class CartController extends Controller
{
    private CartService $cartService;

    public function __construct()
    {
        $this->cartService = new CartService();
    }

    public function index(): void
    {
        $cart = $this->cartService->getCartSummary();

        $this->view('cart/index', [
            'title' => 'Keranjang Belanja — TOKO GILANG',
            'cart' => $cart,
        ]);
    }

    public function add(): void
    {
        $this->verifyCsrfOrAbort();

        if (is_admin()) {
            Session::flash('error', 'Akun Administrator tidak dapat melakukan transaksi pembelian.');
            $this->redirect('katalog');
        }

        $variantId = (int) ($_POST['product_variant_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

        if ($variantId <= 0) {
            Session::flash('error', 'Silakan pilih varian spesifikasi dan warna terlebih dahulu.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? 'katalog');
        }

        try {
            $this->cartService->addItem($variantId, $quantity);
            Session::flash('success', 'Produk berhasil ditambahkan ke keranjang belanja.');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
        }

        if (!empty($_POST['buy_now'])) {
            $this->redirect('checkout');
        }

        $this->redirect('keranjang');
    }

    public function update(): void
    {
        $this->verifyCsrfOrAbort();

        $variantId = (int) ($_POST['product_variant_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);

        if ($variantId > 0) {
            $this->cartService->updateQuantity($variantId, $quantity);
            Session::flash('success', 'Jumlah barang di keranjang diperbarui.');
        }

        $this->redirect('keranjang');
    }

    public function remove(): void
    {
        $this->verifyCsrfOrAbort();

        $variantId = (int) ($_POST['product_variant_id'] ?? 0);
        if ($variantId > 0) {
            $this->cartService->removeItem($variantId);
            Session::flash('success', 'Item dihapus dari keranjang.');
        }

        $this->redirect('keranjang');
    }

    public function wishlist(): void
    {
        $userId = (int) auth_user()['id'];

        $this->view('customer/wishlist', [
            'title' => 'Wishlist Saya — TOKO GILANG',
            'items' => (new Wishlist())->getByUser($userId),
        ]);
    }

    public function toggleWishlist(): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];
        $productId = (int) ($_POST['product_id'] ?? 0);

        if ($productId > 0) {
            $added = (new Wishlist())->toggle($userId, $productId);
            Session::flash('success', $added ? 'Produk disimpan ke Wishlist Anda.' : 'Produk dihapus dari Wishlist.');
        }

        $this->redirect($_SERVER['HTTP_REFERER'] ?? 'wishlist');
    }
}