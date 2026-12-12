<div class="container">
    <!-- Hero / Banner Carousel -->
    <?php if (!empty($banners)): ?>
        <div id="heroBannerCarousel" class="carousel slide rounded-4 overflow-hidden shadow-sm mb-5" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($banners as $idx => $bn): ?>
                    <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                        <div class="position-relative bg-dark text-white" style="min-height: 360px;">
                            <img src="<?= upload_url($bn['image_path']) ?>" class="w-100 object-fit-cover opacity-50" style="height: 360px;" alt="<?= e($bn['title']) ?>">
                            <div class="position-absolute top-50 start-0 translate-middle-y p-4 p-md-5 col-lg-7">
                                <span class="badge bg-primary mb-2 px-3 py-2">PROMO TOKO GILANG</span>
                                <h2 class="fw-bold display-6 mb-2"><?= e($bn['title']) ?></h2>
                                <p class="lead fs-6 text-white-50 mb-4"><?= e($bn['subtitle'] ?? '') ?></p>
                                <a href="<?= base_url(ltrim((string) ($bn['link_url'] ?? 'katalog'), '/')) ?>" class="btn btn-primary px-4 py-2 fw-semibold">
                                    Belanja Sekarang <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($banners) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroBannerCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="bg-primary text-white rounded-4 p-4 p-md-5 mb-5 shadow-sm">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-2">Selamat Datang di TOKO GILANG</h1>
                <p class="lead fs-6 opacity-75 mb-4">Pusat Laptop Kerja & Gaming, SSD NVMe, Monitor IPS, serta Aksesoris Komputer Original Bergaransi Resmi.</p>
                <a href="<?= base_url('katalog') ?>" class="btn btn-light text-primary fw-bold px-4">Jelajahi Katalog Produk</a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Keunggulan Layanan -->
    <div class="row g-3 mb-5">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3"><i class="bi bi-shield-check fs-4"></i></div>
                    <div>
                        <div class="fw-bold small">Garansi Resmi</div>
                        <div class="text-muted" style="font-size:0.75rem;">100% Produk Original</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-3"><i class="bi bi-box-seam fs-4"></i></div>
                    <div>
                        <div class="fw-bold small">Packing Aman</div>
                        <div class="text-muted" style="font-size:0.75rem;">Free Bubble Wrap Tebal</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3"><i class="bi bi-truck fs-4"></i></div>
                    <div>
                        <div class="fw-bold small">Kirim Cepat</div>
                        <div class="text-muted" style="font-size:0.75rem;">JNE, J&T & SiCepat</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-3"><i class="bi bi-headset fs-4"></i></div>
                    <div>
                        <div class="fw-bold small">Konsultasi Spek</div>
                        <div class="text-muted" style="font-size:0.75rem;">Bantuan Teknis Ramah</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Perangkat -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Kategori Perangkat Komputer</h5>
            <a href="<?= base_url('katalog') ?>" class="small text-decoration-none fw-semibold">Semua Produk &rarr;</a>
        </div>
        <div class="row g-3">
            <?php
            $icons = [
                'laptop' => 'bi-laptop',
                'storage' => 'bi-device-ssd',
                'aksesoris' => 'bi-mouse2',
                'monitor' => 'bi-display',
            ];
            ?>
            <?php foreach ($categories as $cat): ?>
                <div class="col-md-3 col-6">
                    <a href="<?= base_url('katalog?kategori=' . urlencode($cat['slug'])) ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                            <div class="text-primary mb-2">
                                <i class="bi <?= $icons[$cat['slug']] ?? 'bi-cpu' ?> fs-1"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1"><?= e($cat['name']) ?></h6>
                            <span class="small text-muted"><?= (int) $cat['product_count'] ?> Produk</span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Produk Unggulan -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0">Produk Unggulan & Terlaris</h5>
                <small class="text-muted">Pilihan perangkat komputer terbaik pelanggan TOKO GILANG</small>
            </div>
            <a href="<?= base_url('katalog?sort=terlaris') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
        </div>

        <div class="row g-3">
            <?php foreach ($featuredProducts as $p): ?>
                <?php
                $hasDiscount = !empty($p['discount_price']) && $p['discount_price'] < $p['price'];
                $displayPrice = $hasDiscount ? (float) $p['discount_price'] : (float) $p['price'];
                ?>
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="position-relative bg-light">
                            <a href="<?= base_url('produk/' . e($p['slug'])) ?>">
                                <img src="<?= upload_url($p['main_image']) ?>" class="card-img-top object-fit-cover" style="height: 190px;" alt="<?= e($p['name']) ?>">
                            </a>
                            <?php if ($hasDiscount): ?>
                                <?php $pct = round((($p['price'] - $p['discount_price']) / $p['price']) * 100); ?>
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">-<?= $pct ?>%</span>
                            <?php endif; ?>
                            <?php if ((int) $p['total_stock'] <= 0): ?>
                                <span class="badge bg-dark position-absolute top-0 end-0 m-2">Stok Habis</span>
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
                                    <span>Terjual <?= (int) $p['sold_count'] ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Produk Terbaru -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0">Katalog Terbaru</h5>
                <small class="text-muted">Perangkat keras dan aksesoris komputer yang baru masuk</small>
            </div>
            <a href="<?= base_url('katalog') ?>" class="btn btn-outline-dark btn-sm">Katalog Lengkap</a>
        </div>

        <div class="row g-3">
            <?php foreach ($latestProducts as $p): ?>
                <?php
                $hasDiscount = !empty($p['discount_price']) && $p['discount_price'] < $p['price'];
                $displayPrice = $hasDiscount ? (float) $p['discount_price'] : (float) $p['price'];
                ?>
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <a href="<?= base_url('produk/' . e($p['slug'])) ?>">
                            <img src="<?= upload_url($p['main_image']) ?>" class="card-img-top object-fit-cover" style="height: 190px;" alt="<?= e($p['name']) ?>">
                        </a>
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
                                    <span>Stok: <?= (int) $p['total_stock'] ?></span>
                                    <span>Terjual <?= (int) $p['sold_count'] ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>