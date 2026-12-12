<?php

declare(strict_types=1);

use App\Core\Session;

$user = auth_user();
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$successMsg = Session::getFlash('success');
$errorMsg = Session::getFlash('error');

$isActive = static function (string $segment) use ($currentUri): string {
    return str_contains($currentUri, $segment) ? 'active bg-primary text-white fw-semibold' : 'text-white-50';
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin Panel — TOKO GILANG') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset_url('css/app.css') ?>" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .admin-sidebar { min-height: 100vh; width: 250px; background: #1e293b; }
        .admin-sidebar .nav-link { border-radius: 0.5rem; margin-bottom: 0.25rem; padding: 0.6rem 0.9rem; transition: 0.2s; }
        .admin-sidebar .nav-link:hover { background: rgba(255,255,255,0.1); color: #fff !important; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar Admin -->
    <aside class="admin-sidebar text-white p-3 d-flex flex-column flex-shrink-0">
        <a href="<?= base_url('admin/dashboard') ?>" class="d-flex align-items-center text-white text-decoration-none mb-3 px-2">
            <i class="bi bi-pc-display-horizontal fs-4 text-info me-2"></i>
            <div>
                <div class="fw-bold lh-1">TOKO GILANG</div>
                <small class="text-white-50" style="font-size: 0.72rem;">Panel Administrator</small>
            </div>
        </a>
        <hr class="border-secondary my-2">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= $isActive('/admin/dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/pesanan') ?>" class="nav-link <?= $isActive('/admin/pesanan') ?>">
                    <i class="bi bi-bag-check me-2"></i> Pesanan
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/produk') ?>" class="nav-link <?= $isActive('/admin/produk') ?>">
                    <i class="bi bi-box-seam me-2"></i> Produk
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/master-data') ?>" class="nav-link <?= $isActive('/admin/master-data') ?>">
                    <i class="bi bi-tags me-2"></i> Kategori & Master
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/stok') ?>" class="nav-link <?= $isActive('/admin/stok') ?>">
                    <i class="bi bi-boxes me-2"></i> Stok / Inventori
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/pelanggan') ?>" class="nav-link <?= $isActive('/admin/pelanggan') ?>">
                    <i class="bi bi-people me-2"></i> Pelanggan
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/promo') ?>" class="nav-link <?= $isActive('/admin/promo') ?>">
                    <i class="bi bi-percent me-2"></i> Promo & Banner
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/laporan') ?>" class="nav-link <?= $isActive('/admin/laporan') ?>">
                    <i class="bi bi-graph-up-arrow me-2"></i> Laporan Penjualan
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/pengaturan') ?>" class="nav-link <?= $isActive('/admin/pengaturan') ?>">
                    <i class="bi bi-gear me-2"></i> Pengaturan Toko
                </a>
            </li>
        </ul>
        <hr class="border-secondary my-2">
        <div class="d-grid gap-2">
            <a href="<?= base_url() ?>" class="btn btn-outline-light btn-sm">
                <i class="bi bi-shop me-1"></i> Lihat Toko Depan
            </a>
            <form action="<?= base_url('logout') ?>" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama Admin -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold text-dark"><?= e($title ?? 'Dashboard Admin') ?></h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Admin</span>
                <span class="small fw-medium text-secondary"><?= e($user['name'] ?? 'Administrator') ?></span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= e($successMsg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorMsg)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($errorMsg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>