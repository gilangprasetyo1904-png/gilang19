<h4 class="fw-bold mb-1">Manajemen Stok & Riwayat Mutasi</h4>
<p class="text-muted small mb-4">Catat penambahan barang masuk dari supplier atau penyesuaian hasil stok fisik (opname).</p>

<div class="row g-4">
    <!-- Form Penyesuaian Stok -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-arrow-left-right me-1 text-primary"></i> Input Mutasi Stok</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/stok/sesuaikan') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih Produk & Varian</label>
                        <select name="product_variant_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Varian Produk --</option>
                            <?php foreach ($variants as $v): ?>
                                <option value="<?= $v['id'] ?>">
                                    [<?= e($v['sku']) ?>] <?= e($v['product_name']) ?> - <?= e($v['spec_name']) ?> / <?= e($v['color_name']) ?> (Stok: <?= (int) $v['stock'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jenis Mutasi</label>
                        <select name="type" class="form-select form-select-sm" required>
                            <option value="in">Stok Masuk (+ Tambah Unit)</option>
                            <option value="out">Stok Keluar (- Kurangi Unit)</option>
                            <option value="adjustment">Stock Opname (Set Nilai Stok Akhir)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jumlah Unit</label>
                        <input type="number" name="quantity" class="form-control form-control-sm" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan / Keterangan</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Misal: Restock supplier distributor resmi" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Mutasi Stok</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Log Pergerakan Stok -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Riwayat Pergerakan Stok Terakhir</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>SKU & Produk</th>
                            <th>Tipe</th>
                            <th>Qty</th>
                            <th>Stok</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($movements)): ?>
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada catatan mutasi stok.</td></tr>
                        <?php else: ?>
                            <?php foreach ($movements as $m): ?>
                                <tr>
                                    <td class="text-muted"><?= format_date($m['created_at']) ?></td>
                                    <td>
                                        <code><?= e($m['sku']) ?></code>
                                        <div class="fw-semibold"><?= e($m['product_name']) ?></div>
                                        <div class="text-muted"><?= e($m['spec_name']) ?> / <?= e($m['color_name']) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($m['type'] === 'in'): ?>
                                            <span class="badge bg-success">Masuk</span>
                                        <?php elseif ($m['type'] === 'out'): ?>
                                            <span class="badge bg-danger">Keluar</span>
                                        <?php else: ?>
                                            <span class="badge bg-info text-dark">Opname</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?= (int) $m['quantity'] ?></td>
                                    <td><?= (int) $m['stock_before'] ?> &rarr; <strong><?= (int) $m['stock_after'] ?></strong></td>
                                    <td>
                                        <div><?= e($m['notes'] ?? '-') ?></div>
                                        <small class="text-muted">Oleh: <?= e($m['actor_name'] ?? 'Sistem') ?></small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>