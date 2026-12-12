<?php
use App\Models\Product;
$baseEffectivePrice = Product::getEffectivePrice($product, 0);
$hasDiscount = $baseEffectivePrice < (float) $product['price'];
?>

<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('katalog?kategori=' . urlencode($product['category_slug'])) ?>" class="text-decoration-none"><?= e($product['category_name']) ?></a></li>
            <li class="breadcrumb-item active"><?= e($product['name']) ?></li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="row g-4">
            <!-- Galeri Foto Produk -->
            <div class="col-md-5">
                <div class="border rounded-4 overflow-hidden bg-light mb-2 text-center">
                    <img id="mainProductPreview" src="<?= upload_url($product['main_image']) ?>" class="img-fluid object-fit-contain" style="max-height: 360px;" alt="<?= e($product['name']) ?>">
                </div>
                <?php if (!empty($images)): ?>
                    <div class="d-flex gap-2 flex-wrap">
                        <img src="<?= upload_url($product['main_image']) ?>" class="rounded border cursor-pointer" style="width:64px;height:64px;object-fit:cover;cursor:pointer;" onclick="document.getElementById('mainProductPreview').src=this.src">
                        <?php foreach ($images as $img): ?>
                            <img src="<?= upload_url($img['image_path']) ?>" class="rounded border" style="width:64px;height:64px;object-fit:cover;cursor:pointer;" onclick="document.getElementById('mainProductPreview').src=this.src">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Informasi & Form Pembelian -->
            <div class="col-md-7">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2"><?= e($product['brand_name']) ?> &bull; <?= e($product['category_name']) ?></span>
                        <h4 class="fw-bold mb-1"><?= e($product['name']) ?></h4>
                    </div>
                    <?php if (is_logged_in() && !is_admin()): ?>
                        <form action="<?= base_url('wishlist/toggle') ?>" method="POST" class="m-0">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                                <i class="bi <?= $isWishlisted ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="d-flex align-items-center gap-3 small text-muted mb-3">
                    <span><i class="bi bi-star-fill text-warning"></i> <strong><?= number_format((float) $product['avg_rating'], 1) ?></strong> (<?= (int) $product['review_count'] ?> ulasan)</span>
                    <span>&bull;</span>
                    <span>Terjual <strong><?= (int) $product['sold_count'] ?></strong> unit</span>
                    <span>&bull;</span>
                    <span>Berat: <strong><?= (int) $product['weight_gram'] ?>g</strong></span>
                </div>

                <div class="p-3 bg-light rounded-3 mb-3">
                    <?php if ($hasDiscount): ?>
                        <div class="text-muted text-decoration-line-through small"><?= rupiah((float) $product['price']) ?></div>
                    <?php endif; ?>
                    <h3 class="fw-bold text-primary mb-0" id="dynamicPriceText"><?= rupiah($baseEffectivePrice) ?></h3>
                </div>

                <form action="<?= base_url('keranjang/tambah') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih Varian Spesifikasi / Kapasitas & Warna:</label>
                        <?php if (empty($variants)): ?>
                            <div class="alert alert-warning small">Varian produk belum tersedia.</div>
                        <?php else: ?>
                            <div class="row g-2">
                                <?php foreach ($variants as $idx => $v): ?>
                                    <?php
                                    $variantPrice = Product::getEffectivePrice($product, (float) $v['additional_price']);
                                    $outOfStock = (int) $v['stock'] <= 0;
                                    ?>
                                    <div class="col-sm-6">
                                        <input type="radio" class="btn-check variant-radio" name="product_variant_id" id="var_<?= $v['id'] ?>"
                                               value="<?= $v['id'] ?>"
                                               data-price="<?= rupiah($variantPrice) ?>"
                                               data-stock="<?= (int) $v['stock'] ?>"
                                               <?= ($idx === 0 && !$outOfStock) ? 'checked' : '' ?>
                                               <?= $outOfStock ? 'disabled' : '' ?> required>
                                        <label class="btn btn-outline-secondary w-100 text-start p-2 small" for="var_<?= $v['id'] ?>">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-semibold"><?= e($v['spec_name']) ?></span>
                                                <span class="badge <?= $outOfStock ? 'bg-danger' : 'bg-light text-dark border' ?>">
                                                    <?= $outOfStock ? 'Habis' : 'Stok: ' . $v['stock'] ?>
                                                </span>
                                            </div>
                                            <div class="d-flex align-items-center gap-1 mt-1 text-muted">
                                                <span class="rounded-circle border" style="width:10px;height:10px;background:<?= e($v['hex_code']) ?>;"></span>
                                                <span><?= e($v['color_name']) ?></span>
                                                <?php if ($v['additional_price'] > 0): ?>
                                                    <span class="ms-auto text-primary fw-semibold">+<?= rupiah((float) $v['additional_price']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-2 align-items-end mb-4">
                        <div class="col-4 col-sm-3">
                            <label class="form-label fw-semibold small">Jumlah Unit</label>
                            <input type="number" name="quantity" id="qtyInput" class="form-control" value="1" min="1" max="50">
                        </div>
                        <div class="col-8 col-sm-9 d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary fw-semibold flex-grow-1 py-2">
                                <i class="bi bi-cart-plus me-1"></i> + Keranjang
                            </button>
                            <button type="submit" name="buy_now" value="1" class="btn btn-primary fw-semibold flex-grow-1 py-2">
                                Beli Sekarang
                            </button>
                        </div>
                    </div>
                </form>

                <div class="border-top pt-3">
                    <h6 class="fw-bold small mb-2">Deskripsi & Spesifikasi Teknis:</h6>
                    <p class="small text-muted mb-0" style="white-space: pre-line;"><?= e($product['description'] ?: 'Tidak ada deskripsi tambahan.') ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Ulasan Pembeli -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h6 class="fw-bold mb-3">Ulasan Pembeli Terverifikasi (<?= count($reviews) ?>)</h6>
        <?php if (empty($reviews)): ?>
            <p class="text-muted small mb-0">Belum ada ulasan untuk produk ini.</p>
        <?php else: ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($reviews as $rev): ?>
                    <div class="border-bottom pb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="small"><?= e($rev['customer_name']) ?></strong>
                            <small class="text-muted"><?= format_date($rev['created_at']) ?></small>
                        </div>
                        <div class="text-warning small mb-1">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="bi <?= $s <= (int) $rev['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="small text-muted mb-0"><?= e($rev['comment'] ?? '') ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Produk Terkait -->
    <?php if (!empty($relatedProducts)): ?>
        <h6 class="fw-bold mb-3">Produk Serupa Lainnya</h6>
        <div class="row g-3">
            <?php foreach ($relatedProducts as $rp): ?>
                <?php $rPrice = Product::getEffectivePrice($rp, 0); ?>
                <div class="col-lg-3 col-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <a href="<?= base_url('produk/' . e($rp['slug'])) ?>">
                            <img src="<?= upload_url($rp['main_image']) ?>" class="card-img-top object-fit-cover" style="height: 150px;" alt="<?= e($rp['name']) ?>">
                        </a>
                        <div class="card-body p-3">
                            <a href="<?= base_url('produk/' . e($rp['slug'])) ?>" class="text-dark text-decoration-none fw-semibold small d-block mb-1">
                                <?= e($rp['name']) ?>
                            </a>
                            <div class="fw-bold text-primary small"><?= rupiah($rPrice) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.variant-radio').forEach(function (radio) {
    radio.addEventListener('change', function () {
        if (this.checked) {
            document.getElementById('dynamicPriceText').textContent = this.dataset.price;
            const qtyInput = document.getElementById('qtyInput');
            qtyInput.max = this.dataset.stock;
            if (parseInt(qtyInput.value, 10) > parseInt(this.dataset.stock, 10)) {
                qtyInput.value = this.dataset.stock;
            }
        }
    });
});
</script>