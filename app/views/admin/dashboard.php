<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Operasional TOKO GILANG</h4>
        <p class="text-muted small mb-0">Ringkasan performa penjualan, pesanan masuk, dan status inventaris hari ini.</p>
    </div>
    <a href="<?= base_url('admin/produk/tambah') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold">Total Pendapatan</span>
                    <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-3"><i class="bi bi-cash-stack fs-5"></i></span>
                </div>
                <h5 class="fw-bold mb-0"><?= rupiah((float) $stats['total_revenue']) ?></h5>
                <small class="text-muted">Akumulasi transaksi lunas</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold">Omzet Bulan Ini</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3"><i class="bi bi-graph-up-arrow fs-5"></i></span>
                </div>
                <h5 class="fw-bold mb-0"><?= rupiah((float) $stats['month_revenue']) ?></h5>
                <small class="text-muted"><?= date('F Y') ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold">Perlu Verifikasi / Bayar</span>
                    <span class="badge bg-warning bg-opacity-10 text-warning p-2 rounded-3"><i class="bi bi-hourglass-split fs-5"></i></span>
                </div>
                <h5 class="fw-bold mb-0"><?= (int) $stats['pending_orders'] ?> Pesanan</h5>
                <a href="<?= base_url('admin/pesanan?status=awaiting_verification') ?>" class="small text-decoration-none">Cek verifikasi &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold">Pelanggan & Stok Kritis</span>
                    <span class="badge bg-danger bg-opacity-10 text-danger p-2 rounded-3"><i class="bi bi-exclamation-triangle fs-5"></i></span>
                </div>
                <h5 class="fw-bold mb-0"><?= (int) $stats['total_customers'] ?> Pelanggan</h5>
                <small class="text-danger fw-semibold"><?= (int) $stats['low_stock_count'] ?> varian stok &le; 5</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Pesanan Terbaru -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Pesanan Terbaru</h6>
                <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($stats['recent_orders'])): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada pesanan masuk.</td></tr>
                        <?php else: ?>
                            <?php foreach ($stats['recent_orders'] as $ord): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($ord['order_number']) ?></td>
                                    <td><?= e($ord['customer_name']) ?></td>
                                    <td><?= rupiah((float) $ord['grand_total']) ?></td>
                                    <td><?= status_badge($ord['status']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= base_url('admin/pesanan/' . $ord['id']) ?>" class="btn btn-light btn-sm">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Peringatan Stok Menipis -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-box-seam me-1"></i> Peringatan Stok Menipis (&le; 5 Unit)</h6>
                <a href="<?= base_url('admin/stok') ?>" class="btn btn-outline-danger btn-sm">Restock</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Produk & Varian</th>
                            <th class="text-end">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($lowStockVariants)): ?>
                            <tr><td colspan="3" class="text-center py-3 text-muted">Semua stok varian dalam batas aman.</td></tr>
                        <?php else: ?>
                            <?php foreach ($lowStockVariants as $lv): ?>
                                <tr>
                                    <td><code><?= e($lv['sku']) ?></code></td>
                                    <td><?= e($lv['product_name']) ?> <span class="text-muted">(<?= e($lv['spec_name']) ?> / <?= e($lv['color_name']) ?>)</span></td>
                                    <td class="text-end"><span class="badge bg-danger"><?= (int) $lv['stock'] ?> unit</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Produk Terlaris -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-trophy text-warning me-1"></i> Produk Komputer Terlaris</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php foreach ($stats['top_products'] as $tp): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <div class="fw-semibold small"><?= e($tp['name']) ?></div>
                                <div class="text-muted" style="font-size:0.75rem;">
                                    SKU: <?= e($tp['sku_prefix']) ?> &bull; Sisa Stok: <?= (int) $tp['total_stock'] ?>
                                </div>
                            </div>
                            <span class="badge bg-primary rounded-pill"><?= (int) $tp['sold_count'] ?> terjual</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>