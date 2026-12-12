<?php use App\Models\Product; ?>

<div class="container">
    <h4 class="fw-bold mb-1">Wishlist Produk Favorit</h4>
    <p class="text-muted small mb-4">Daftar perangkat komputer yang Anda simpan untuk dibeli nanti.</p>

    <?php if (empty($items)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-heart fs-1 text-muted mb-2"></i>
            <h6 class="fw-bold">Wishlist Anda Masih Kosong</h6>
            <p class="text-muted small mb-3">Klik ikon hati pada halaman detail produk untuk menyimpannya di sini.</p>
            <div><a href="<?= base_url('katalog') ?>" class="btn btn-primary btn-sm">Jelajahi Produk</a></div>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($items as $p): ?>
                <?php $price = Product::getEffectivePrice($p, 0); ?>
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <a href="<?= base_url('produk/' . e($p['slug'])) ?>">
                            <img src="<?= upload_url($p['main_image']) ?>" class="card-img-top object-fit-cover" style="height: 180px;" alt="<?= e($p['name']) ?>">
                        </a>
                        <div class="card-body d-flex flex-column p-3">
                            <div class="text-muted small mb-1"><?= e($p['brand_name']) ?></div>
                            <a href="<?= base_url('produk/' . e($p['slug'])) ?>" class="text-dark text-decoration-none fw-semibold small mb-2">
                                <?= e($p['name']) ?>
                            </a>
                            <div class="fw-bold text-primary mb-3"><?= rupiah($price) ?></div>
                            <div class="mt-auto d-flex gap-2">
                                <a href="<?= base_url('produk/' . e($p['slug'])) ?>" class="btn btn-primary btn-sm flex-grow-1">Lihat</a>
                                <form action="<?= base_url('wishlist/toggle') ?>" method="POST" class="m-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>