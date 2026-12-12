<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Detail Pesanan #<?= e($order['order_number']) ?></h4>
        <span class="text-muted small">Dipesan pada <?= format_date($order['created_at']) ?></span>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/pesanan/' . $order['id'] . '/cetak') ?>" target="_blank" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak Invoice / Packing Slip
        </a>
        <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Item & Pengiriman -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Item Perangkat yang Dipesan</h6>
                <?= status_badge($order['status']) ?>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Varian</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($it['product_name']) ?></td>
                                <td><?= e($it['variant_label']) ?></td>
                                <td class="text-end"><?= rupiah((float) $it['unit_price']) ?></td>
                                <td class="text-center"><?= (int) $it['quantity'] ?></td>
                                <td class="text-end fw-semibold"><?= rupiah((float) $it['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="text-end">Subtotal Produk</td>
                            <td class="text-end fw-semibold"><?= rupiah((float) $order['subtotal']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end">Ongkos Kirim (<?= e($order['courier_name']) ?> - <?= e($order['service_name']) ?>)</td>
                            <td class="text-end"><?= rupiah((float) $order['shipping_cost']) ?></td>
                        </tr>
                        <?php if ($order['discount_amount'] > 0): ?>
                            <tr>
                                <td colspan="4" class="text-end text-success">Diskon Kupon (<?= e($order['coupon_code'] ?? '') ?>)</td>
                                <td class="text-end text-success">- <?= rupiah((float) $order['discount_amount']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="4" class="text-end fw-bold fs-6">Grand Total</td>
                            <td class="text-end fw-bold fs-6 text-primary"><?= rupiah((float) $order['grand_total']) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Alamat & Catatan -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Informasi Penerima & Pengiriman</h6>
            </div>
            <div class="card-body small">
                <p class="mb-1"><strong>Akun Pemesan:</strong> <?= e($order['customer_name']) ?> (<?= e($order['customer_email']) ?> / <?= e($order['customer_phone'] ?? '-') ?>)</p>
                <p class="mb-2"><strong>Alamat Tujuan:</strong><br><?= nl2br(e($order['address_snapshot'])) ?></p>
                <?php if (!empty($order['notes'])): ?>
                    <div class="alert alert-light border mb-0"><strong>Catatan Pelanggan:</strong> <?= e($order['notes']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Riwayat Status -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Log Riwayat Status Pesanan</h6>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush small">
                    <?php foreach ($histories as $h): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <div>
                                <?= status_badge($h['status']) ?>
                                <span class="ms-2"><?= e($h['notes'] ?? '-') ?></span>
                            </div>
                            <span class="text-muted"><?= format_date($h['created_at']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Verifikasi Pembayaran, Input Resi & Status -->
    <div class="col-lg-4">
        <!-- Verifikasi Pembayaran -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Verifikasi Pembayaran</h6>
            </div>
            <div class="card-body small">
                <div class="mb-2"><strong>Tujuan:</strong> <?= e($order['bank_name']) ?> (<?= e($order['account_number']) ?>)</div>
                <div class="mb-2"><strong>Status Bayar:</strong> <?= status_badge($payment['status'] ?? 'unpaid') ?></div>

                <?php if (!empty($payment['proof_image'])): ?>
                    <div class="border rounded p-2 mb-3 bg-light">
                        <div class="mb-1"><strong>Pengirim:</strong> <?= e($payment['sender_name'] ?? '-') ?></div>
                        <div class="mb-2"><strong>Nominal Transfer:</strong> <?= rupiah((float) $payment['transfer_amount']) ?></div>
                        <a href="<?= upload_url($payment['proof_image']) ?>" target="_blank">
                            <img src="<?= upload_url($payment['proof_image']) ?>" alt="Bukti Transfer" class="img-fluid rounded border">
                        </a>
                    </div>

                    <?php if ($payment['status'] === 'pending'): ?>
                        <form action="<?= base_url('admin/pesanan/' . $order['id'] . '/verifikasi-bayar') ?>" method="POST" class="mb-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="decision" value="verified">
                            <button type="submit" class="btn btn-success btn-sm w-100 mb-2">
                                <i class="bi bi-check-circle me-1"></i> Terima & Verifikasi Lunas
                            </button>
                        </form>
                        <form action="<?= base_url('admin/pesanan/' . $order['id'] . '/verifikasi-bayar') ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="decision" value="rejected">
                            <input type="text" name="rejection_reason" class="form-control form-control-sm mb-2" placeholder="Alasan penolakan..." required>
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Tolak Bukti Transfer</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted mb-0">Pelanggan belum mengunggah bukti transfer.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Pengiriman & Nomor Resi -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Pengiriman & Nomor Resi</h6>
            </div>
            <div class="card-body small">
                <div class="mb-2"><strong>Kurir:</strong> <?= e($order['courier_name']) ?> - <?= e($order['service_name']) ?></div>
                <?php if (!empty($shipment['tracking_number'])): ?>
                    <div class="alert alert-info py-2">
                        <strong>No. Resi:</strong> <code><?= e($shipment['tracking_number']) ?></code>
                    </div>
                <?php endif; ?>

                <?php if (!in_array($order['status'], ['cancelled', 'completed'], true)): ?>
                    <form action="<?= base_url('admin/pesanan/' . $order['id'] . '/kirim') ?>" method="POST">
                        <?= csrf_field() ?>
                        <label class="form-label fw-semibold">Input / Perbarui No. Resi</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="tracking_number" class="form-control text-uppercase" value="<?= e($shipment['tracking_number'] ?? '') ?>" placeholder="Contoh: JNE882910293" required>
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ubah Status Manual -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Ubah Status Pesanan</h6>
            </div>
            <div class="card-body small">
                <form action="<?= base_url('admin/pesanan/' . $order['id'] . '/status') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <select name="status" class="form-select form-select-sm">
                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                            <option value="paid" <?= $order['status'] === 'paid' ? 'selected' : '' ?>>Sudah Dibayar</option>
                            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Sedang Diproses / Dikemas</option>
                            <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Dikirim</option>
                            <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Batalkan Pesanan (Kembalikan Stok)</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan perubahan status...">
                    </div>
                    <button type="submit" class="btn btn-dark btn-sm w-100">Simpan Status</button>
                </form>
            </div>
        </div>
    </div>
</div>