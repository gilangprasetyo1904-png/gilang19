<div class="container">
    <div class="row g-4">
        <!-- Sidebar Filter -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-funnel me-1 text-primary"></i> Filter Produk</h6>
                    <a href="<?= base_url('katalog') ?>" class="small text-decoration-none">Reset</a>
                </div>
                <div class="card-body small">
                    <form action="<?= base_url('katalog') ?>" method="GET">
                        <?php if (!empty($filters['q'])): ?>
                            <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="kategori" class="form-select form-select-sm">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= e($cat['slug']) ?>" <?= $filters['kategori'] === $cat['slug'] ? 'selected' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Merek (Brand)</label>
                            <select name="merek" class="form-select form-select-sm">
                                <option value="">Semua Merek</option>
                                <?php foreach ($brands as $br): ?>
                                    <option value="<?= e($br['slug']) ?>" <?= $filters['merek'] === $br['slug'] ? 'selected' : '' ?>>
                                        <?= e($br['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Spesifikasi / Kapasitas</label>
                            <select name="spec_id" class="form-select form-select-sm">
                                <option value="">Semua Spesifikasi</option>
                                <?php foreach ($specs as $sp): ?>
                                    <option value="<?= $sp['id'] ?>" <?= (string) $filters['spec_id'] === (string) $sp['id'] ? 'selected' : '' ?>>
                                        <?= e($sp['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Warna</label>
                            <select name="color_id" class="form-select form-select-sm">
                                <option value="">Semua Warna</option>
                                <?php foreach ($colors as $cl): ?>
                                    <option value="<?= $cl['id'] ?>" <?= (string) $filters['color_id'] === (string) $cl['id'] ? 'selected' : '' ?>>
                                        <?= e($cl['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rentang Harga (Rp)</label>
                            <div class="row g-1">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="<?= e((string) $filters['min_price']) ?>">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Maks" value="<?= e((string) $filters['max_price']) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="inStockCheck" <?= !empty($filters['in_stock']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="inStockCheck">Hanya stok tersedia</label>
                        </div>

                        <input type="hidden" name="sort" value="<?= e((string) $filters['sort']) ?>">
                        <button type="submit" class="btn btn-primary btn-sm w-100">Terapkan Filter</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Produk -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="small text-muted">
                        Menampilkan <strong><?= count($catalog['items']) ?></strong> dari <strong><?= (int) $catalog['total'] ?></strong> produk
                        <?php if (!empty($filters['q'])): ?>
                            untuk pencarian "<strong><?= e($filters['q']) ?></strong>"
                        <?php endif; ?>
                    </div>
                    <form action="<?= base_url('katalog') ?>" method="GET" class="d-flex align-items-center gap-2">
                        <?php foreach ($filters as $k => $v): ?>
                            <?php if ($k !== 'sort' && $v !== ''): ?>
                                <input type="hidden" name="<?= e($k) ?>" value="<?= e((string) $v) ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <label class="small text-muted text-nowrap">Urutkan:</label>
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="terbaru" <?= $filters['sort'] === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="terlaris" <?= $filters['sort'] === 'terlaris' ? 'selected' : '' ?>>Terlaris</option>
                            <option value="termurah" <?= $filters['sort'] === 'termurah' ? 'selected' : '' ?>>Harga Terendah</option>
                            <option value="termahal" <?= $filters['sort'] === 'termahal' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        </select>
                    </form>
                </div>
            </div>

            <?php if (empty($catalog['items'])): ?>
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                    <i class="bi bi-search fs-1 text-muted mb-2"></i>
                    <h6 class="fw-bold">Produk Tidak Ditemukan</h6>
                    <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau atur ulang filter yang dipilih.</p>
                    <div><a href="<?= base_url('katalog') ?>" class="btn btn-primary btn-sm">Lihat Semua Produk</a></div>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($catalog['items'] as $p): ?>
                        <?php
                        $hasDiscount = !empty($p['discount_price']) && $p['discount_price'] < $p['price'];
                        $displayPrice = $hasDiscount ? (float) $p['discount_price'] : (float) $p['price'];
                        ?>
                        <div class="col-md-4 col-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                                <div class="position-relative bg-light">
                                    <a href="<?= base_url('produk/' . e($p['slug'])) ?>">
                                        <img src="<?= upload_url($p['main_image']) ?>" class="card-img-top object-fit-cover" style="height: 190px;" alt="<?= e($p['name']) ?>">
                                    </a>
                                    <?php if ($hasDiscount): ?>
                                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">Promo</span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body d-flex flex-column p-3">
                                    <div class="text-muted small mb-1"><?= e($p['brand_name']) ?> &bull; <?= e($p['category_name']) ?></div>
                                    <a href="<?= base_url('produk/' . e($p['slug'])) ?>" class="text-dark text-decoration-none fw-semibold small mb-2">
                                        <?= e($p['name']) ?>
                                    </a>
                                    <div class="mt-auto">
                                        <?php if ($hasDiscount): ?>
                                            <div class="text-muted text-decoration-line-through" style="font-size:0.75rem;"><?= rupiah((float) $p['price']) ?></div>
                                        <?php endif; ?>
                                        <div class="fw-bold text-primary"><?= rupiah($displayPrice) ?></div>
                                        <div class="d-flex justify-content-between align-items-center text-muted mt-2 pt-2 border-top" style="font-size:0.75rem;">
                                            <span><i class="bi bi-star-fill text-warning"></i> <?= number_format((float) $p['avg_rating'], 1) ?></span>
                                            <span>Stok: <?= (int) $p['total_stock'] ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($catalog['total_pages'] > 1): ?>
                    <nav class="mt-4">
                        <ul class="pagination pagination-sm justify-content-center">
                            <?php for ($i = 1; $i <= $catalog['total_pages']; $i++): ?>
                                <?php
                                $queryParams = array_merge($filters, ['page' => $i]);
                                $url = base_url('katalog?' . http_build_query($queryParams));
                                ?>
                                <li class="page-item <?= $i === (int) $catalog['page'] ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= $url ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>