<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Pesanan #<?= e($order['order_number']) ?></h4>
            <span class="text-muted small">Tanggal Transaksi: <?= format_date($order['created_at']) ?></span>
        </div>
        <a href="<?= base_url('pesanan-saya') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Item, Ulasan & Linimasa -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Daftar Produk Dipesan</h6>
                    <?= status_badge($order['status']) ?>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($it['product_name']) ?></div>
                                        <div class="text-muted"><?= e($it['variant_label']) ?></div>

                                        <?php if ($order['status'] === 'completed' && !$it['already_reviewed']): ?>
                                            <form action="<?= base_url('pesanan/' . e($order['order_number']) . '/ulasan') ?>" method="POST" class="mt-2 p-2 bg-light rounded border">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="product_id" value="<?= $it['product_id'] ?>">
                                                <div class="fw-semibold mb-1 text-primary">Tulis Ulasan Produk Ini:</div>
                                                <div class="row g-1">
                                                    <div class="col-4">
                                                        <select name="rating" class="form-select form-select-sm">
                                                            <option value="5">5 Bintang - Sangat Puas</option>
                                                            <option value="4">4 Bintang - Puas</option>
                                                            <option value="3">3 Bintang - Cukup</option>
                                                            <option value="2">2 Bintang - Kurang</option>
                                                            <option value="1">1 Bintang - Buruk</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="text" name="comment" class="form-control form-control-sm" placeholder="Ceritakan pengalaman Anda..." required>
                                                    </div>
                                                    <div class="col-2">
                                                        <button type="submit" class="btn btn-primary btn-sm w-100">Kirim</button>
                                                    </div>
                                                </div>
                                            </form>
                                        <?php elseif ($it['already_reviewed']): ?>
                                            <span class="badge bg-success-subtle text-success mt-1">Sudah Diulas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end"><?= rupiah((float) $it['unit_price']) ?></td>
                                    <td class="text-center"><?= (int) $it['quantity'] ?></td>
                                    <td class="text-end fw-semibold"><?= rupiah((float) $it['subtotal']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end">Subtotal Produk</td>
                                <td class="text-end"><?= rupiah((float) $order['subtotal']) ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Ongkos Kirim (<?= e($order['courier_name']) ?> - <?= e($order['service_name']) ?>)</td>
                                <td class="text-end"><?= rupiah((float) $order['shipping_cost']) ?></td>
                            </tr>
                            <?php if ($order['discount_amount'] > 0): ?>
                                <tr>
                                    <td colspan="3" class="text-end text-success">Diskon Kupon</td>
                                    <td class="text-end text-success">- <?= rupiah((float) $order['discount_amount']) ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-6">Total Pembayaran</td>
                                <td class="text-end fw-bold fs-6 text-primary"><?= rupiah((float) $order['grand_total']) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Alamat & Pengiriman -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 p-4 small">
                <h6 class="fw-bold mb-2">Alamat & Pengiriman Paket</h6>
                <p class="mb-2"><?= nl2br(e($order['address_snapshot'])) ?></p>
                <div class="p-2 bg-light rounded border">
                    <strong>Ekspedisi:</strong> <?= e($order['courier_name']) ?> (<?= e($order['service_name']) ?>) &bull;
                    <strong>No. Resi:</strong> <?= !empty($shipment['tracking_number']) ? '<code>' . e($shipment['tracking_number']) . '</code>' : '<span class="text-muted">Menunggu pengiriman</span>' ?>
                </div>
            </div>

            <!-- Riwayat Status -->
            <div class="card border-0 shadow-sm rounded-4 p-4 small">
                <h6 class="fw-bold mb-3">Riwayat Status Pesanan</h6>
                <ul class="list-group list-group-flush">
                    <?php foreach ($histories as $h): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <div>
                                <?= status_badge($h['status']) ?>
                                <span class="ms-2"><?= e($h['notes'] ?? '') ?></span>
                            </div>
                            <span class="text-muted"><?= format_date($h['created_at']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Kolom Kanan: Instruksi & Bukti Pembayaran + Aksi Pelanggan -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 small">
                <h6 class="fw-bold mb-3">Informasi Pembayaran</h6>

                <?php if (!empty($payment['rejection_reason'])): ?>
                    <div class="alert alert-danger py-2">
                        <strong>Bukti Pembayaran Ditolak:</strong><br>
                        <?= e($payment['rejection_reason']) ?>
                    </div>
                <?php endif; ?>

                <div class="p-3 bg-primary bg-opacity-10 rounded-3 mb-3">
                    <div class="text-muted">Transfer ke Rekening:</div>
                    <div class="fw-bold fs-6 text-primary"><?= e($order['bank_name']) ?></div>
                    <div class="fw-bold">No. Rek: <code><?= e($order['account_number']) ?></code></div>
                    <div>a.n. <strong><?= e($order['account_holder']) ?></strong></div>
                    <hr class="my-2">
                    <div class="text-muted">Total Nominal Transfer:</div>
                    <div class="fw-bold fs-5 text-dark"><?= rupiah((float) $order['grand_total']) ?></div>
                </div>

                <?php if (!empty($order['payment_instructions'])): ?>
                    <p class="text-muted mb-3"><?= e($order['payment_instructions']) ?></p>
                <?php endif; ?>

                <?php if ($order['status'] === 'pending'): ?>
                    <form action="<?= base_url('pesanan/' . e($order['order_number']) . '/bayar') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Nama Pemilik Rekening Pengirim</label>
                            <input type="text" name="sender_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Nominal yang Ditransfer (Rp)</label>
                            <input type="number" name="transfer_amount" class="form-control form-control-sm" value="<?= (int) $order['grand_total'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Unggah Foto Bukti Transfer</label>
                            <input type="file" name="proof_image" class="form-control form-control-sm" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                            <i class="bi bi-upload me-1"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                <?php elseif (!empty($payment['proof_image'])): ?>
                    <div class="border rounded p-2 bg-light">
                        <div class="mb-1"><strong>Bukti Terkirim:</strong></div>
                        <img src="<?= upload_url($payment['proof_image']) ?>" alt="Bukti Transfer" class="img-fluid rounded border">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Aksi Pelanggan -->
            <?php if ($order['status'] === 'shipped'): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 small">
                    <h6 class="fw-bold mb-2">Konfirmasi Penerimaan Paket</h6>
                    <p class="text-muted">Sudah menerima perangkat dengan kondisi baik dan sesuai pesanan?</p>
                    <form action="<?= base_url('pesanan/' . e($order['order_number']) . '/selesai') ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Pesanan Diterima & Selesai
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if (in_array($order['status'], ['pending', 'awaiting_verification'], true)): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 small">
                    <form action="<?= base_url('pesanan/' . e($order['order_number']) . '/batalkan') ?>" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100" data-confirm="Yakin ingin membatalkan pesanan ini?">
                            Batalkan Pesanan
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>