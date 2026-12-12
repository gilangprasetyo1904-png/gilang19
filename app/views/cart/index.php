<div class="container">
    <h4 class="fw-bold mb-1">Keranjang Belanja</h4>
    <p class="text-muted small mb-4">Periksa kembali daftar perangkat komputer dan jumlah unit sebelum melanjutkan ke pembayaran.</p>

    <?php if (empty($cart['items'])): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-cart-x fs-1 text-muted mb-2"></i>
            <h5 class="fw-bold">Keranjang Belanja Masih Kosong</h5>
            <p class="text-muted small mb-4">Jelajahi koleksi laptop, storage SSD/HDD, dan aksesoris komputer pilihan di TOKO GILANG.</p>
            <div>
                <a href="<?= base_url('katalog') ?>" class="btn btn-primary px-4">Mulai Belanja Sekarang</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Produk & Varian</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th style="width:145px;">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart['items'] as$item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= upload_url($item['main_image']) ?>" alt="<?= e($item['product_name']) ?>" class="rounded border object-fit-cover" style="width:60px;height:60px;">
                                                <div>
                                                    <a href="<?= base_url('produk/' . e($item['product_slug'])) ?>" class="fw-semibold text-dark text-decoration-none small d-block">
                                                        <?= e($item['product_name']) ?>
                                                    </a>
                                                    <div class="text-muted" style="font-size:0.75rem;">
                                                        <?= e($item['spec_name']) ?> / <?= e($item['color_name']) ?> &bull; SKU: <code><?= e($item['sku']) ?></code>
                                                    </div>
                                                    <div class="text-muted" style="font-size:0.75rem;">Stok tersedia: <?= (int) $item['stock'] ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end small fw-semibold"><?= rupiah((float) $item['unit_price']) ?></td>
                                        <td>
                                            <form action="<?= base_url('keranjang/update') ?>" method="POST" class="d-flex gap-1 m-0">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="product_variant_id" value="<?= $item['product_variant_id'] ?>">
                                                <input type="number" name="quantity" class="form-control form-control-sm text-center" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= (int) $item['stock'] ?>">
                                                <button type="submit" class="btn btn-outline-secondary btn-sm" title="Perbarui">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end fw-bold text-primary small"><?= rupiah((float) $item['line_total']) ?></td>
                                        <td class="text-end">
                                            <form action="<?= base_url('keranjang/hapus') ?>" method="POST" class="m-0">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="product_variant_id" value="<?= $item['product_variant_id'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3">Ringkasan Belanja</h6>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Total Item</span>
                        <span class="fw-semibold"><?= (int) $cart['total_qty'] ?> unit</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Estimasi Berat Paket</span>
                        <span class="fw-semibold"><?= number_format((int) $cart['total_weight_gram']) ?> gram</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total Harga Produk</span>
                        <span class="fw-bold fs-5 text-primary"><?= rupiah((float) $cart['subtotal']) ?></span>
                    </div>

                    <?php if (is_logged_in()): ?>
                        <a href="<?= base_url('checkout') ?>" class="btn btn-primary w-100 py-2 fw-semibold">
                            Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-primary w-100 py-2 fw-semibold mb-2">
                            Masuk untuk Checkout
                        </a>
                        <p class="text-muted text-center mb-0" style="font-size:0.75rem;">Isi keranjang Anda akan otomatis tersimpan setelah masuk.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>