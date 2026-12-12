<div class="container">
    <h4 class="fw-bold mb-1">Pesanan Saya</h4>
    <p class="text-muted small mb-4">Pantau status pembayaran, pengiriman resi, dan riwayat pembelian Anda di TOKO GILANG.</p>

    <?php if (empty($orders)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-bag-x fs-1 text-muted mb-2"></i>
            <h6 class="fw-bold">Belum Ada Riwayat Pesanan</h6>
            <p class="text-muted small mb-3">Anda belum pernah melakukan pemesanan perangkat di TOKO GILANG.</p>
            <div><a href="<?= base_url('katalog') ?>" class="btn btn-primary btn-sm">Lihat Katalog Produk</a></div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Metode Bayar</th>
                            <th>Total Tagihan</th>
                            <th>No. Resi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <tr>
                                <td class="fw-bold"><?= e($ord['order_number']) ?></td>
                                <td class="text-muted"><?= format_date($ord['created_at']) ?></td>
                                <td><?= e($ord['bank_name']) ?></td>
                                <td class="fw-bold text-primary"><?= rupiah((float) $ord['grand_total']) ?></td>
                                <td>
                                    <?= !empty($ord['tracking_number']) ? '<code>' . e($ord['tracking_number']) . '</code>' : '<span class="text-muted">-</span>' ?>
                                </td>
                                <td><?= status_badge($ord['status']) ?></td>
                                <td class="text-end">
                                    <a href="<?= base_url('pesanan/' . e($ord['order_number'])) ?>" class="btn btn-primary btn-sm">
                                        Detail & Bayar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>