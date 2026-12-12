<?php
use App\Core\Session;

$user = auth_user();
$cartCount = (int) Session::get('cart_count', 0);
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? config('name')) ?></title>
    <link rel="stylesheet" href="<?= asset_url('vendor/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset_url('vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- Top Info Bar -->
    <div class="bg-dark text-white-50 py-1 small d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <span><i class="bi bi-cpu me-1 text-info"></i> Pusat Laptop, Storage & Aksesoris Komputer Bergaransi Resmi</span>
            <div>
                <a href="<?= base_url('kontak') ?>" class="text-white-50 text-decoration-none me-3">Bantuan & Kontak</a>
                <span><i class="bi bi-truck me-1"></i> Pengiriman Seluruh Indonesia</span>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="<?= base_url('/') ?>">
                <i class="bi bi-pc-display-horizontal fs-4 me-2"></i>
                <span>TOKO <span class="text-dark">GILANG</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <!-- Search Bar -->
                <form action="<?= base_url('katalog') ?>" method="GET" class="d-flex mx-lg-auto my-2 my-lg-0 w-100" style="max-width: 440px;">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" placeholder="Cari laptop, SSD, mouse, monitor..." value="<?= e($_GET['q'] ?? '') ?>">
                        <button class="btn btn-primary" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
                    </div>
                </form>

                <!-- Menu Links -->
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link <?= str_ends_with($currentUri, '/') ? 'active fw-semibold' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($currentUri, '/katalog') ? 'active fw-semibold' : '' ?>" href="<?= base_url('katalog') ?>">Katalog</a>
                    </li>

                    <?php if (is_logged_in()): ?>
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="<?= base_url('wishlist') ?>" title="Wishlist">
                                <i class="bi bi-heart fs-5"></i>
                                <span class="d-lg-none ms-1">Wishlist</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?= base_url('keranjang') ?>" title="Keranjang Belanja">
                            <i class="bi bi-cart3 fs-5"></i>
                            <span class="d-lg-none ms-1">Keranjang</span>
                            <span id="navbar-cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger <?= $cartCount > 0 ? '' : 'd-none' ?>">
                                <?= $cartCount ?>
                            </span>
                        </a>
                    </li>

                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown ms-lg-2">
                            <a class="nav-link dropdown-toggle btn btn-outline-secondary px-3 py-1 rounded-pill" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> <?= e($user['name'] ?? 'Akun') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item fw-semibold text-primary" href="<?= base_url('admin/dashboard') ?>"><i class="bi bi-speedometer2 me-2"></i>Panel Admin</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="<?= base_url('profil') ?>"><i class="bi bi-person me-2"></i>Profil & Alamat</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('pesanan') ?>"><i class="bi bi-bag-check me-2"></i>Pesanan Saya</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('wishlist') ?>"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="<?= base_url('logout') ?>" method="POST" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-primary btn-sm px-3" href="<?= base_url('login') ?>">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm px-3" href="<?= base_url('register') ?>">Daftar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Alerts -->
    <div class="container mt-3">
        <?php if (Session::hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= e((string) Session::getFlash('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php if (Session::hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e((string) Session::getFlash('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <main class="flex-grow-1 py-3">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold text-white mb-3"><i class="bi bi-pc-display-horizontal text-info me-2"></i>TOKO GILANG</h5>
                    <p class="text-white-50 small">Solusi lengkap kebutuhan perangkat keras komputer, laptop kerja & gaming, penyimpanan SSD/HDD, serta aksesoris original bergaransi resmi.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-semibold text-white mb-3">Kategori</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= base_url('katalog?kategori=laptop') ?>" class="text-white-50 text-decoration-none">Laptop</a></li>
                        <li class="mb-2"><a href="<?= base_url('katalog?kategori=storage') ?>" class="text-white-50 text-decoration-none">SSD & HDD</a></li>
                        <li class="mb-2"><a href="<?= base_url('katalog?kategori=aksesoris') ?>" class="text-white-50 text-decoration-none">Aksesoris & Periferal</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-semibold text-white mb-3">Layanan Pelanggan</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= base_url('pesanan') ?>" class="text-white-50 text-decoration-none">Cek Status Pesanan</a></li>
                        <li class="mb-2"><a href="<?= base_url('kontak') ?>" class="text-white-50 text-decoration-none">Hubungi Kami</a></li>
                        <li class="mb-2"><a href="<?= base_url('kontak#garansi') ?>" class="text-white-50 text-decoration-none">Kebijakan Garansi</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-semibold text-white mb-3">Kontak Toko</h6>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2 text-info"></i>Jl. Pegambiran Permai Blok S no 1</li>
                        <li class="mb-2"><i class="bi bi-whatsapp me-2 text-info"></i>+62 812-3456-7890</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2 text-info"></i>support@tokogilang.local</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
           <div class="text-center text-white-50 small">
                &copy; <?= date('Y') ?> TOKO GILANG. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    <script src="<?= asset_url('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= asset_url('js/app.js') ?>"></script>
    <?php include APP_PATH . '/views/partials/chatbot.php'; ?>
</body>
</html>