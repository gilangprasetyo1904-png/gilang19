<div class="container">
    <h4 class="fw-bold mb-1">Checkout Pesanan</h4>
    <p class="text-muted small mb-4">Lengkapi alamat pengiriman, layanan kurir, dan metode pembayaran TOKO GILANG.</p>

    <?php if (empty($addresses)): ?>
        <div class="alert alert-warning rounded-4 p-4">
            <h6 class="fw-bold mb-1"><i class="bi bi-geo-alt me-1"></i> Alamat Pengiriman Belum Tersedia</h6>
            <p class="small mb-3">Anda belum menambahkan alamat tujuan pengiriman pada profil akun Anda.</p>
            <a href="<?= base_url('profil') ?>" class="btn btn-primary btn-sm">Tambah Alamat di Profil Saya</a>
        </div>
    <?php else: ?>
        <!-- Form Cek Kupon (GET) -->
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
            <form action="<?= base_url('checkout') ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <label class="small fw-semibold mb-0"><i class="bi bi-ticket-perforated text-primary me-1"></i> Punya Kode Kupon Promo?</label>
                </div>
                <div class="col-md-5">
                    <input type="text" name="coupon" class="form-control form-control-sm text-uppercase" placeholder="Masukkan kode kupon (misal: GILANGTECH10)" value="<?= e($couponCode) ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary btn-sm w-100">Gunakan Kupon</button>
                </div>
            </form>
        </div>

        <form action="<?= base_url('checkout/proses') ?>" method="POST" data-prevent-double>
            <?= csrf_field() ?>
            <?php if ($appliedCoupon): ?>
                <input type="hidden" name="coupon_code" value="<?= e($appliedCoupon['code']) ?>">
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-7">
                    <!-- 1. Alamat Pengiriman -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0">1. Pilih Alamat Pengiriman</h6>
                            <a href="<?= base_url('profil') ?>" class="small text-decoration-none">+ Kelola Alamat</a>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($addresses as $idx => $addr): ?>
                                <label class="border rounded-3 p-3 d-flex gap-3 align-items-start" style="cursor:pointer;">
                                    <input class="form-check-input mt-1" type="radio" name="address_id" value="<?= $addr['id'] ?>" <?= ($addr['is_primary'] || $idx === 0) ? 'checked' : '' ?> required>
                                    <div class="small">
                                        <div class="fw-bold">
                                            <?= e($addr['recipient_name']) ?>
                                            <span class="badge bg-secondary ms-1"><?= e($addr['label']) ?></span>
                                        </div>
                                        <div class="text-muted"><?= e($addr['phone']) ?></div>
                                        <div><?= e($addr['address_line']) ?>, <?= e($addr['city']) ?>, <?= e($addr['province']) ?> <?= e($addr['postal_code']) ?></div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2. Jasa Pengiriman -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <h6 class="fw-bold mb-3">2. Pilih Layanan Pengiriman (Berat Paket: <?= max(1, (int) ceil($cart['total_weight_gram'] / 1000)) ?> kg)</h6>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($shippingMethods as $idx => $sm): ?>
                                <label class="border rounded-3 p-3 d-flex justify-content-between align-items-center" style="cursor:pointer;">
                                    <div class="d-flex align-items-center gap-3">
                                        <input class="form-check-input shipping-radio" type="radio" name="shipping_method_id"
                                               value="<?= $sm['id'] ?>"
                                               data-cost="<?= (float) $sm['calculated_cost'] ?>"
                                               <?= $idx === 0 ? 'checked' : '' ?> required>
                                        <div class="small">
                                            <div class="fw-bold"><?= e($sm['courier_name']) ?> — <?= e($sm['service_name']) ?></div>
                                            <div class="text-muted">Estimasi tiba: <?= e($sm['estimated_days']) ?></div>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-primary small"><?= rupiah((float) $sm['calculated_cost']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 3. Metode Pembayaran -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <h6 class="fw-bold mb-3">3. Pilih Metode Pembayaran Transfer</h6>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($paymentMethods as $idx => $pm): ?>
                                <label class="border rounded-3 p-3 d-flex gap-3 align-items-start" style="cursor:pointer;">
                                    <input class="form-check-input mt-1" type="radio" name="payment_method_id" value="<?= $pm['id'] ?>" <?= $idx === 0 ? 'checked' : '' ?> required>
                                    <div class="small">
                                        <div class="fw-bold"><?= e($pm['bank_name']) ?></div>
                                        <div class="text-muted">No. Rek/Akun: <code><?= e($pm['account_number']) ?></code> a.n. <strong><?= e($pm['account_holder']) ?></strong></div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <label class="form-label fw-bold small">Catatan Tambahan untuk Penjual (Opsional)</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Contoh: Tolong packing kayu / bubble wrap ekstra..."></textarea>
                    </div>
                </div>

                <!-- Ringkasan Tagihan -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h6 class="fw-bold mb-3">Ringkasan Pesanan</h6>
                        <div class="d-flex flex-column gap-2 mb-3 small">
                            <?php foreach ($cart['items'] as $item): ?>
                                <div class="d-flex justify-content-between border-bottom pb-2">
                                    <div>
                                        <div class="fw-semibold"><?= e($item['product_name']) ?></div>
                                        <div class="text-muted"><?= e($item['spec_name']) ?> / <?= e($item['color_name']) ?> &times; <?= (int) $item['quantity'] ?></div>
                                    </div>
                                    <span class="fw-semibold"><?= rupiah((float) $item['line_total']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php
                        $initialShipping = !empty($shippingMethods) ? (float) $shippingMethods[0]['calculated_cost'] : 0.0;
                        $discount = $appliedCoupon ? (float) $appliedCoupon['calculated_discount'] : 0.0;
                        $initialGrandTotal = max(0, (float) $cart['subtotal'] + $initialShipping - $discount);
                        ?>

                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Subtotal Produk</span>
                            <span class="fw-semibold"><?= rupiah((float) $cart['subtotal']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Ongkos Kirim</span>
                            <span class="fw-semibold" id="shippingCostLabel"><?= rupiah($initialShipping) ?></span>
                        </div>
                        <?php if ($discount > 0): ?>
                            <div class="d-flex justify-content-between small mb-2 text-success">
                                <span>Diskon Kupon (<?= e($appliedCoupon['code']) ?>)</span>
                                <span class="fw-semibold">- <?= rupiah($discount) ?></span>
                            </div>
                        <?php endif; ?>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold">Total Pembayaran</span>
                            <span class="fw-bold fs-5 text-primary" id="grandTotalLabel"><?= rupiah($initialGrandTotal) ?></span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="bi bi-lock-fill me-1"></i> Buat Pesanan Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
(function () {
    const subtotal = <?= (float) $cart['subtotal'] ?>;
    const discount = <?= $appliedCoupon ? (float) $appliedCoupon['calculated_discount'] : 0 ?>;
    const formatRupiah = (num) => 'Rp ' + Math.round(num).toLocaleString('id-ID');

    document.querySelectorAll('.shipping-radio').forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (this.checked) {
                const shipCost = parseFloat(this.dataset.cost || '0');
                const grandTotal = Math.max(0, subtotal + shipCost - discount);
                document.getElementById('shippingCostLabel').textContent = formatRupiah(shipCost);
                document.getElementById('grandTotalLabel').textContent = formatRupiah(grandTotal);
            }
        });
    });
})();
</script>