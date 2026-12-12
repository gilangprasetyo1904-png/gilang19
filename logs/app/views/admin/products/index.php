<?php

declare(strict_types=1);

/** @var array $products */
/** @var array $categories */
/** @var string $search */
/** @var string $categoryId */

$products = $products ?? [];
$categories = $categories ?? [];
$search = (string) ($search ?? ($_GET['q'] ?? ''));
$categoryId = (string) ($categoryId ?? ($_GET['category'] ?? ''));
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Kelola Produk</h4>
        <p class="text-muted small mb-0">Daftar seluruh produk, harga, stok varian, dan status visibilitas di katalog.</p>
    </div>
    <a href="<?= base_url('admin/produk/tambah') ?>" class="btn btn-primary btn-sm fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
    </a>
</div>

<!-- Filter & Pencarian -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= base_url('admin/produk') ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control form-control-sm"
                       placeholder="Cari nama produk atau SKU..." value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select form-select-sm">
                    <option value="">-- Semua Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (string) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm flex-grow-1">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                <?php if ($search !== '' || $categoryId !== ''): ?>
                    <a href="<?= base_url('admin/produk') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Produk -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 64px;">Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori & Merek</th>
                    <th>Harga Dasar</th>
                    <th class="text-center">Total Stok</th>
                    <th class="text-center">Status</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-50"></i>
                            Belum ada produk yang sesuai dengan filter.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <?php
                        $thumb = $p['primary_image'] ?? $p['image_path'] ?? '';
                        $totalStock = (int) ($p['total_stock'] ?? $p['stock'] ?? 0);
                        $isActive = (int) ($p['is_active'] ?? 1) === 1;
                        $isFeatured = (int) ($p['is_featured'] ?? 0) === 1;
                        ?>
                        <tr>
                            <td>
                                <?php if ($thumb !== ''): ?>
                                    <img src="<?= upload_url($thumb) ?>" alt="<?= e($p['name']) ?>"
                                         class="rounded border" style="width: 48px; height: 48px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted"
                                         style="width: 48px; height: 48px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= e($p['name']) ?></div>
                                <div class="small text-muted">
                                    Slug: <code><?= e($p['slug'] ?? '-') ?></code>
                                    <?php if ($isFeatured): ?>
                                        <span class="badge bg-warning text-dark ms-1">Unggulan</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-medium"><?= e($p['category_name'] ?? '-') ?></div>
                                <div class="small text-muted"><?= e($p['brand_name'] ?? '-') ?></div>
                            </td>
                            <td class="fw-semibold">
                                <?= rupiah((float) ($p['base_price'] ?? 0)) ?>
                            </td>
                            <td class="text-center">
                                <?php if ($totalStock > 5): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle"><?= $totalStock ?> unit</span>
                                <?php elseif ($totalStock > 0): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Sisa <?= $totalStock ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isActive): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= base_url('admin/produk/edit/' . (int) $p['id']) ?>"
                                       class="btn btn-sm btn-outline-primary" title="Edit Produk">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="<?= base_url('admin/produk/hapus/' . (int) $p['id']) ?>"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Produk">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>