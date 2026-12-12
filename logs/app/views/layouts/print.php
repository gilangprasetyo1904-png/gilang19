<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Cetak Dokumen — TOKO GILANG') ?></title>
    <link rel="stylesheet" href="<?= asset_url('vendor/bootstrap/bootstrap.min.css') ?>">
    <style>
        body {
            background: #fff;
            color: #111827;
            font-size: 13px;
        }
        .print-header {
            border-bottom: 2px solid #111827;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body class="p-4">
    <div class="container-fluid">
        <div class="no-print mb-3 d-flex justify-content-between align-items-center bg-light p-3 rounded border">
            <span class="fw-semibold">Pratinjau Cetak Dokumen</span>
            <div>
                <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
                <button onclick="window.close()" class="btn btn-outline-secondary btn-sm ms-1">Tutup</button>
            </div>
        </div>

        <div class="print-header d-flex justify-content-between align-items-start">
            <div>
                <h4 class="fw-bold mb-1">TOKO GILANG</h4>
                <div class="text-muted small">Pusat Laptop, Storage & Aksesoris Komputer</div>
                <div class="text-muted small">Jl. Teknologi No. 28 | Telp: +62 812-3456-7890</div>
            </div>
            <div class="text-end">
                <h5 class="fw-bold mb-1"><?= e($docTitle ?? 'LAPORAN') ?></h5>
                <div class="text-muted small">Dicetak: <?= date('d/m/Y H:i') ?></div>
            </div>
        </div>

        <?= $content ?>
    </div>
</body>
</html>