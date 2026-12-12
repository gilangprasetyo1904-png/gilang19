<?php

declare(strict_types=1);

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\CatalogController;
use App\Controllers\AuthController;
use App\Controllers\ProfileController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\CustomerOrderController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\ProductController;
use App\Controllers\Admin\MasterDataController;
use App\Controllers\Admin\InventoryController;
use App\Controllers\Admin\CustomerController;
use App\Controllers\Admin\OrderController;
use App\Controllers\Admin\PromoController;
use App\Controllers\Admin\ReportController;
use App\Controllers\Admin\SettingController;

/** @var Router $router */

// --- RUTE PUBLIK ---
$router->get('/', [HomeController::class, 'index']);
$router->get('/kontak', [HomeController::class, 'help']);
$router->get('/bantuan', [HomeController::class, 'help']);
$router->get('/katalog', [CatalogController::class, 'index']);
$router->get('/produk/{slug}', [CatalogController::class, 'detail']);

// --- AUTENTIKASI ---
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/reset-password', [AuthController::class, 'showResetPassword']);
$router->post('/reset-password', [AuthController::class, 'resetPassword']);

// --- KERANJANG (TAMU & PELANGGAN) ---
$router->get('/keranjang', [CartController::class, 'index']);
$router->post('/keranjang/tambah', [CartController::class, 'add']);
$router->post('/keranjang/update', [CartController::class, 'update']);
$router->post('/keranjang/hapus', [CartController::class, 'remove']);

// --- RUTE PELANGGAN (WAJIB LOGIN) ---
$router->get('/wishlist', [CartController::class, 'wishlist'], ['auth']);
$router->post('/wishlist/toggle', [CartController::class, 'toggleWishlist'], ['auth']);

$router->get('/checkout', [CheckoutController::class, 'index'], ['auth']);
$router->post('/checkout', [CheckoutController::class, 'process'], ['auth']);
$router->post('/checkout/proses', [CheckoutController::class, 'process'], ['auth']);
$router->post('/chatbot/tanya', [App\Controllers\ChatbotController::class, 'ask']);

$router->get('/pesanan', [CustomerOrderController::class, 'index'], ['auth']);
$router->get('/pesanan-saya', [CustomerOrderController::class, 'index'], ['auth']);
$router->get('/pesanan/{orderNumber}', [CustomerOrderController::class, 'detail'], ['auth']);
$router->get('/pesanan/{orderNumber}/invoice', [CustomerOrderController::class, 'invoice'], ['auth']);
$router->get('/pesanan/{orderNumber}/cetak', [CustomerOrderController::class, 'invoice'], ['auth']);
$router->post('/pesanan/{orderNumber}/bayar', [CustomerOrderController::class, 'uploadPayment'], ['auth']);
$router->post('/pesanan/{orderNumber}/batal', [CustomerOrderController::class, 'cancel'], ['auth']);
$router->post('/pesanan/{orderNumber}/batalkan', [CustomerOrderController::class, 'cancel'], ['auth']);
$router->post('/pesanan/{orderNumber}/selesai', [CustomerOrderController::class, 'confirmReceived'], ['auth']);
$router->post('/pesanan/{orderNumber}/ulasan', [CustomerOrderController::class, 'storeReview'], ['auth']);
$router->post('/ulasan/simpan', [CustomerOrderController::class, 'storeReview'], ['auth']);

$router->get('/profil', [ProfileController::class, 'index'], ['auth']);
$router->post('/profil/update', [ProfileController::class, 'updateProfile'], ['auth']);
$router->post('/profil/password', [ProfileController::class, 'updatePassword'], ['auth']);
$router->post('/alamat/simpan', [ProfileController::class, 'storeAddress'], ['auth']);
$router->post('/alamat/utama/{id}', [ProfileController::class, 'setPrimaryAddress'], ['auth']);
$router->post('/alamat/hapus/{id}', [ProfileController::class, 'deleteAddress'], ['auth']);

// --- RUTE ADMIN (WAJIB LOGIN & ROLE ADMIN) ---
$router->get('/admin/dashboard', [DashboardController::class, 'index'], ['auth', 'role:admin']);

$router->get('/admin/produk', [ProductController::class, 'index'], ['auth', 'role:admin']);
$router->get('/admin/produk/tambah', [ProductController::class, 'create'], ['auth', 'role:admin']);
$router->post('/admin/produk/simpan', [ProductController::class, 'store'], ['auth', 'role:admin']);
$router->get('/admin/produk/edit/{id}', [ProductController::class, 'edit'], ['auth', 'role:admin']);
$router->post('/admin/produk/update/{id}', [ProductController::class, 'update'], ['auth', 'role:admin']);
$router->post('/admin/produk/hapus/{id}', [ProductController::class, 'delete'], ['auth', 'role:admin']);
$router->post('/admin/produk/gambar/hapus/{id}', [ProductController::class, 'deleteImage'], ['auth', 'role:admin']);

$router->get('/admin/master-data', [MasterDataController::class, 'index'], ['auth', 'role:admin']);
$router->post('/admin/master-data/simpan', [MasterDataController::class, 'store'], ['auth', 'role:admin']);
$router->post('/admin/master-data/hapus', [MasterDataController::class, 'delete'], ['auth', 'role:admin']);

$router->get('/admin/stok', [InventoryController::class, 'index'], ['auth', 'role:admin']);
$router->post('/admin/stok/sesuaikan', [InventoryController::class, 'adjust'], ['auth', 'role:admin']);

$router->get('/admin/pelanggan', [CustomerController::class, 'index'], ['auth', 'role:admin']);
$router->post('/admin/pelanggan/toggle-status/{id}', [CustomerController::class, 'toggleStatus'], ['auth', 'role:admin']);

$router->get('/admin/pesanan', [OrderController::class, 'index'], ['auth', 'role:admin']);
$router->get('/admin/pesanan/{id}', [OrderController::class, 'show'], ['auth', 'role:admin']);
$router->get('/admin/pesanan/{id}/invoice', [OrderController::class, 'invoice'], ['auth', 'role:admin']);
$router->get('/admin/pesanan/{id}/cetak', [OrderController::class, 'invoice'], ['auth', 'role:admin']);
$router->post('/admin/pesanan/{id}/status', [OrderController::class, 'updateStatus'], ['auth', 'role:admin']);
$router->post('/admin/pesanan/{id}/verifikasi-bayar', [OrderController::class, 'verifyPayment'], ['auth', 'role:admin']);
$router->post('/admin/pesanan/{id}/resi', [OrderController::class, 'updateShipment'], ['auth', 'role:admin']);

$router->get('/admin/promo', [PromoController::class, 'index'], ['auth', 'role:admin']);
$router->post('/admin/promo/kupon/simpan', [PromoController::class, 'storeCoupon'], ['auth', 'role:admin']);
$router->post('/admin/promo/kupon/hapus/{id}', [PromoController::class, 'deleteCoupon'], ['auth', 'role:admin']);
$router->post('/admin/promo/banner/simpan', [PromoController::class, 'storeBanner'], ['auth', 'role:admin']);
$router->post('/admin/promo/banner/hapus/{id}', [PromoController::class, 'deleteBanner'], ['auth', 'role:admin']);

$router->get('/admin/laporan', [ReportController::class, 'index'], ['auth', 'role:admin']);
$router->get('/admin/laporan/export', [ReportController::class, 'export'], ['auth', 'role:admin']);

$router->get('/admin/pengaturan', [SettingController::class, 'index'], ['auth', 'role:admin']);
$router->post('/admin/pengaturan/simpan', [SettingController::class, 'update'], ['auth', 'role:admin']);
$router->post('/admin/pengaturan/kurir/simpan', [SettingController::class, 'storeShipping'], ['auth', 'role:admin']);
$router->post('/admin/pengaturan/pembayaran/simpan', [SettingController::class, 'storePaymentMethod'], ['auth', 'role:admin']);