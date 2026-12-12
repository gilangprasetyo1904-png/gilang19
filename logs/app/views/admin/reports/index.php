<?php
/** @var string $startDate */
/** @var string $endDate */
/** @var array $summary */
/** @var array $orders */
/** @var array $categorySales */

$startDate = $startDate ?? date('Y-m-01');
$endDate = $endDate ?? date('Y-m-d');
$summary = $summary ?? [];
$orders = $orders ?? [];
$categorySales = $categorySales ?? [];
?>

<style>
@media print {
    /* Sembunyikan sidebar admin, navbar atas, form filter, dan tombol aksi saat mencetak */
    aside, nav, .sidebar, .navbar, .no-print {
        display: none !important;
    }
    main, .content-wrapper, .container-fluid {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    body {
        background: #ffffff !important;
        color: #000000 !important;
        font-size: 12px;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
    }
    .print-header {
        display: block !important;
    }
}
.print-header {
    display: none;
}
</style>

<!-- Kop Laporan Khusus Saat Dicetak -->
<div class="print-header border-bottom pb-3 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-0">TOKO GILANG</h3>
            <div class="small text-muted">Laporan Rekapitulasi Penjualan Resmi</div>
        </div>
        <div class="text-end small">
            <div><strong>Periode:</strong> <?= date('d M Y', strtotime($startDate)) ?> s/d <?= date('d M Y', strtotime($endDate)) ?></div>
            <div><strong>Dicetak pada:</strong> <?= date('d M Y, H:i') ?> WIB</div>
        </div>
    </div>
</div>

<!-- Header Halaman (Layar) -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
    <div>
        <h3 class="fw-bold mb-1">Laporan Penjualan TOKO GILANG</h3>
        <p class="text-muted small mb-0">Rekapitulasi omzet transaksi lunas berdasarkan rentang tanggal.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-sm fw-semibold px-3">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
        <a href="<?= base_url('admin/laporan/export?start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate)) ?>"
           class="btn btn-success btn-sm fw-semibold px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </div>
</div>

<!-- Filter Rentang Tanggal -->
<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body">
        <form action="<?= base_url('admin/laporan') ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= e($startDate) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= e($endDate) ?>" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Kartu Ringkasan Omzet -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Jumlah Transaksi</div>
                <h4 class="fw-bold mb-0"><?= (int) ($summary['total_orders'] ?? 0) ?> Pesanan</h4>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Penjualan Produk</div>
                <h4 class="fw-bold mb-0"><?= rupiah((float) ($summary['total_product_sales'] ?? 0)) ?></h4>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Ongkos Kirim</div>
                <h4 class="fw-bold mb-0"><?= rupiah((float) ($summary['total_shipping'] ?? 0)) ?></h4>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm bg-primary text-white h-100">
            <div class="card-body">
                <div class="small opacity-75 mb-1">Total Omzet Bersih</div>
                <h4 class="fw-bold mb-0"><?= rupiah((float) ($summary['net_revenue'] ?? 0)) ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Rincian Transaksi & Penjualan per Kategori -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Rincian Transaksi Lunas</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Grand Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Tidak ada transaksi pada periode ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($order['order_number']) ?></td>
                                    <td class="small"><?= format_date($order['created_at']) ?></td>
                                    <td><?= e($order['customer_name'] ?? '-') ?></td>
                                    <td class="fw-bold"><?= rupiah((float) ($order['grand_total'] ?? 0)) ?></td>
                                    <td><?= status_badge((string) $order['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Penjualan per Kategori</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th class="text-center">Terjual</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categorySales)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categorySales as $cat): ?>
                                <tr>
                                    <td><?= e($cat['category_name']) ?></td>
                                    <td class="text-center"><?= (int) $cat['total_qty'] ?></td>
                                    <td class="text-end fw-semibold"><?= rupiah((float) $cat['total_sales']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>