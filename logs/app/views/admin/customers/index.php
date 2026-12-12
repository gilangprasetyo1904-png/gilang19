<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Pelanggan TOKO GILANG</h4>
        <p class="text-muted small mb-0">Daftar akun pelanggan terdaftar beserta ringkasan riwayat belanja.</p>
    </div>
    <form action="<?= base_url('admin/pelanggan') ?>" method="GET" class="d-flex gap-2">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama / email / HP..." value="<?= e($search) ?>">
        <button type="submit" class="btn btn-dark btn-sm">Cari</button>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>Kontak</th>
                    <th>Terdaftar Sejak</th>
                    <th>Total Pesanan</th>
                    <th>Total Belanja</th>
                    <th>Status Akun</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data pelanggan.</td></tr>
                <?php else: ?>
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($c['name']) ?></td>
                            <td>
                                <div><?= e($c['email']) ?></div>
                                <div class="text-muted"><?= e($c['phone'] ?? '-') ?></div>
                            </td>
                            <td class="text-muted"><?= format_date($c['created_at']) ?></td>
                            <td><?= (int) $c['total_orders'] ?> transaksi</td>
                            <td class="fw-bold text-primary"><?= rupiah((float) $c['total_spent']) ?></td>
                            <td>
                                <?php if ($c['is_active']): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <form action="<?= base_url('admin/pelanggan/toggle/' . $c['id']) ?>" method="POST" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                        <?= $c['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>