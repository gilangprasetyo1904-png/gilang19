<?php

declare(strict_types=1);

/** @var array|null $product */
/** @var array $categories */
/** @var array $brands */
/** @var array $sizes */
/** @var array $colors */
/** @var array $variants */
/** @var array $images */

$isEdit = !empty($product);
$actionUrl = $isEdit ? base_url('admin/produk/update/' . $product['id']) : base_url('admin/produk/simpan');
$variants = $variants ?? [];
$images = $images ?? [];
$sizes = $sizes ?? [];
$colors = $colors ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h4>
        <p class="text-muted small mb-0">Lengkapi informasi produk, varian spesifikasi/warna, stok, dan galeri foto.</p>
    </div>
    <a href="<?= base_url('admin/produk') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
    </a>
</div>

<form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Informasi Utama Produk -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Informasi Dasar Produk</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required
                               placeholder="Contoh: ASUS ROG Strix G16 Gaming Laptop"
                               value="<?= e(old('name', $product['name'] ?? '')) ?>">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int) $cat['id'] ?>"
                                        <?= (string) old('category_id', $product['category_id'] ?? '') === (string) $cat['id'] ? 'selected' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Merek / Brand <span class="text-danger">*</span></label>
                            <select name="brand_id" class="form-select" required>
                                <option value="">-- Pilih Merek --</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= (int) $brand['id'] ?>"
                                        <?= (string) old('brand_id', $product['brand_id'] ?? '') === (string) $brand['id'] ? 'selected' : '' ?>>
                                        <?= e($brand['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="short_description" class="form-control" rows="2"
                                  placeholder="Ringkasan keunggulan utama produk..."><?= e(old('short_description', $product['short_description'] ?? '')) ?></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deskripsi & Spesifikasi Lengkap</label>
                        <textarea name="description" class="form-control" rows="5"
                                  placeholder="Tulis spesifikasi detail (Processor, RAM, Storage, Layar, Garansi, dll)..."><?= e(old('description', $product['description'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Varian Produk (SKU, Harga, Stok) -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">Varian Produk & Stok</h6>
                        <small class="text-muted">Minimal 1 varian (SKU, harga jual, dan stok awal wajib diisi).</small>
                    </div>
                    <button type="button" id="btnAddVariant" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Varian
                    </button>
                </div>
                <div class="card-body">
                    <div id="variantsContainer">
                        <?php
                        $rows = !empty($variants) ? $variants : [[
                            'id' => '',
                            'sku' => '',
                            'size_id' => '',
                            'color_id' => '',
                            'price' => $product['base_price'] ?? '',
                            'stock' => 10,
                        ]];
                        foreach ($rows as $idx => $v):
                        ?>
                        <div class="variant-row border rounded p-3 mb-3 bg-light">
                            <input type="hidden" name="variants[<?= $idx ?>][id]" value="<?= e((string) ($v['id'] ?? '')) ?>">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Kode SKU <span class="text-danger">*</span></label>
                                    <input type="text" name="variants[<?= $idx ?>][sku]" class="form-control form-control-sm" required
                                           placeholder="SKU-001" value="<?= e((string) ($v['sku'] ?? '')) ?>">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Spesifikasi / Ukuran</label>
                                    <select name="variants[<?= $idx ?>][size_id]" class="form-select form-select-sm">
                                        <option value="">Standard</option>
                                        <?php foreach ($sizes as $sz): ?>
                                            <option value="<?= (int) $sz['id'] ?>"
                                                <?= (string) ($v['size_id'] ?? '') === (string) $sz['id'] ? 'selected' : '' ?>>
                                                <?= e($sz['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Warna</label>
                                    <select name="variants[<?= $idx ?>][color_id]" class="form-select form-select-sm">
                                        <option value="">Default</option>
                                        <?php foreach ($colors as $cl): ?>
                                            <option value="<?= (int) $cl['id'] ?>"
                                                <?= (string) ($v['color_id'] ?? '') === (string) $cl['id'] ? 'selected' : '' ?>>
                                                <?= e($cl['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" name="variants[<?= $idx ?>][price]" class="form-control form-control-sm" required min="0"
                                           value="<?= e((string) ($v['price'] ?? '')) ?>">
                                </div>
                                <div class="col-md-2 d-flex gap-1">
                                    <div class="flex-grow-1">
                                        <label class="form-label small fw-semibold">Stok <span class="text-danger">*</span></label>
                                        <input type="number" name="variants[<?= $idx ?>][stock]" class="form-control form-control-sm" required min="0"
                                               value="<?= e((string) ($v['stock'] ?? 0)) ?>">
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-variant align-self-end" title="Hapus Varian">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Harga Dasar, Berat & Status -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Pengaturan & Harga</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga Dasar Tampil (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="base_price" class="form-control" required min="0"
                               value="<?= e((string) old('base_price', $product['base_price'] ?? '')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Berat (gram)</label>
                        <input type="number" name="weight_gram" class="form-control" min="1"
                               value="<?= e((string) old('weight_gram', $product['weight_gram'] ?? 1000)) ?>">
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="isActive" name="is_active" value="1"
                            <?= (int) old('is_active', $product['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Tampilkan di Katalog (Aktif)</label>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="isFeatured" name="is_featured" value="1"
                            <?= (int) old('is_featured', $product['is_featured'] ?? 0) === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isFeatured">Produk Unggulan (Featured)</label>
                    </div>
                </div>
            </div>

            <!-- Gambar Produk -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Galeri Foto Produk</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Unggah Foto Baru (JPG/PNG/WEBP)</label>
                        <input type="file" name="images[]" class="form-control form-control-sm" accept="image/*" multiple>
                        <small class="text-muted d-block mt-1">Bisa memilih lebih dari 1 gambar sekaligus.</small>
                    </div>

                    <?php if (!empty($images)): ?>
                        <div class="row g-2 mt-2">
                            <?php foreach ($images as $img): ?>
                                <div class="col-6 position-relative">
                                    <img src="<?= upload_url($img['image_path']) ?>" class="img-thumbnail w-100" style="height: 100px; object-fit: cover;">
                                    <?php if (!empty($img['is_primary'])): ?>
                                        <span class="badge bg-primary position-absolute top-0 start-0 m-1">Utama</span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary fw-semibold py-2">
                    <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Simpan Perubahan Produk' : 'Simpan Produk Baru' ?>
                </button>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('variantsContainer');
    const btnAdd = document.getElementById('btnAddVariant');
    let variantIndex = container.querySelectorAll('.variant-row').length;

    btnAdd?.addEventListener('click', () => {
        const firstRow = container.querySelector('.variant-row');
        if (!firstRow) return;

        const clone = firstRow.cloneNode(true);
        clone.querySelectorAll('input, select').forEach((el) => {
            if (el.name) {
                el.name = el.name.replace(/\[\d+\]/, `[${variantIndex}]`);
            }
            if (el.type === 'hidden') {
                el.value = '';
            } else if (el.tagName === 'INPUT') {
                el.value = el.name.includes('[stock]') ? '10' : '';
            } else if (el.tagName === 'SELECT') {
                el.selectedIndex = 0;
            }
        });
        container.appendChild(clone);
        variantIndex++;
    });

    container.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-remove-variant');
        if (!btn) return;
        const rows = container.querySelectorAll('.variant-row');
        if (rows.length > 1) {
            btn.closest('.variant-row').remove();
        } else {
            alert('Minimal harus terdapat 1 varian produk.');
        }
    });
});
</script>