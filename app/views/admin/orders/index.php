<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Manajemen Pesanan Pelanggan</h4>
        <p class="text-muted small mb-0">Verifikasi bukti transfer, proses pengemasan, dan input nomor resi pengiriman.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">
        <form action="<?= base_url('admin/pesanan') ?>" method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control" placeholder="Cari No. Pesanan atau Nama Pelanggan..." value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status Pesanan --</option>
                    <option value="pending" <?= $selectedStatus === 'pending' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                    <option value="awaiting_verification" <?= $selectedStatus === 'awaiting_verification' ? 'selected' : '' ?>>Menunggu Verifikasi Bukti</option>
                    <option value="paid" <?= $selectedStatus === 'paid' ? 'selected' : '' ?>>Sudah Dibayar (Paid)</option>
                    <option value="processing" <?= $selectedStatus === 'processing' ? 'selected' : '' ?>>Sedang Diproses</option>
                    <option value="shipped" <?= $selectedStatus === 'shipped' ? 'selected' : '' ?>>Dikirim</option>
                    <option value="completed" <?= $selectedStatus === 'completed' ? 'selected' : '' ?>>Selesai</option>
                    <option value="cancelled" <?= $selectedStatus === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Pembayaran & Kurir</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data pesanan ditemukan.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="fw-bold"><?= e($o['order_number']) ?></td>
                            <td class="text-muted"><?= format_date($o['created_at']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($o['customer_name']) ?></div>
                                <div class="text-muted"><?= e($o['customer_email']) ?></div>
                            </td>
                            <td>
                                <div><?= e($o['bank_name']) ?></div>
                                <div class="text-muted"><?= e($o['courier_name']) ?> (<?= e($o['service_name']) ?>)</div>
                            </td>
                            <td class="fw-bold text-primary"><?= rupiah((float) $o['grand_total']) ?></td>
                            <td><?= status_badge($o['status']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('admin/pesanan/' . $o['id']) ?>" class="btn btn-primary btn-sm">Kelola</a>
                                <a href="<?= base_url('admin/pesanan/' . $o['id'] . '/cetak') ?>" target="_blank" class="btn btn-outline-secondary btn-sm" title="Cetak Invoice">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>