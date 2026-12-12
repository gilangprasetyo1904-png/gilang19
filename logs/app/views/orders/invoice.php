<?php
/** @var array $order */
/** @var array $items */
/** @var array|null $payment */
/** @var array|null $shipment */

$items = $items ?? [];
$payment = $payment ?? null;
$shipment = $shipment ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= e($order['order_number']) ?> — TOKO GILANG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #212529; }
        .invoice-box { max-width: 820px; margin: 30px auto; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        @media print {
            body { background: #fff; }
            .invoice-box { box-shadow: none; margin: 0; padding: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-2 mx-auto no-print" style="max-width: 820px;">
        <button onclick="window.close(); window.history.back();" class="btn btn-outline-secondary btn-sm">&larr; Kembali</button>
        <button onclick="window.print()" class="btn btn-primary btn-sm fw-semibold">Cetak / Simpan PDF</button>
    </div>

    <div class="invoice-box">
        <div class="row border-bottom pb-4 mb-4 align-items-center">
            <div class="col-sm-6">
                <h3 class="fw-bold text-primary mb-1">TOKO GILANG</h3>
                <p class="text-muted small mb-0">Pusat Komputer, Laptop &amp; Aksesoris Terpercaya</p>
            </div>
            <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                <h4 class="fw-bold mb-1">INVOICE</h4>
                <div class="small text-muted">No. Pesanan: <strong class="text-dark">#<?= e($order['order_number']) ?></strong></div>
                <div class="small text-muted">Tanggal: <?= date('d M Y, H:i', strtotime((string) $order['created_at'])) ?></div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-6 mb-3 mb-sm-0">
                <h6 class="text-uppercase text-muted small fw-bold mb-2">Ditagihkan &amp; Dikirim Kepada:</h6>
                <div class="fw-bold"><?= e($order['recipient_name'] ?? $order['customer_name'] ?? '-') ?></div>
                <div class="small"><?= e($order['recipient_phone'] ?? '-') ?></div>
                <div class="small text-muted mt-1">
                    <?= e($order['shipping_address'] ?? '-') ?><br>
                    <?= e($order['shipping_city'] ?? '') ?> <?= e($order['shipping_postal_code'] ?? '') ?>
                </div>
            </div>
            <div class="col-sm-6 text-sm-end">
                <h6 class="text-uppercase text-muted small fw-bold mb-2">Pembayaran &amp; Pengiriman:</h6>
                <div class="small">Metode Bayar: <strong><?= e($order['payment_method_name'] ?? 'Transfer Bank') ?></strong></div>
                <div class="small">Status Pesanan: <strong class="text-uppercase"><?= e(str_replace('_', ' ', (string) $order['status'])) ?></strong></div>
                <div class="small mt-1">Kurir: <strong><?= e(($order['courier_name'] ?? 'Reguler') . ' - ' . ($order['service_name'] ?? '')) ?></strong></div>
                <?php if (!empty($shipment['tracking_number'])): ?>
                    <div class="small">No. Resi: <strong><?= e($shipment['tracking_number']) ?></strong></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;" class="text-center">No</th>
                        <th>Produk &amp; Varian</th>
                        <th class="text-end" style="width: 140px;">Harga Satuan</th>
                        <th class="text-center" style="width: 70px;">Qty</th>
                        <th class="text-end" style="width: 150px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $i => $item): ?>
                        <?php
                        $qty = (int) ($item['quantity'] ?? $item['qty'] ?? 1);
                        $itemSubtotal = (float) ($item['subtotal'] ?? 0);
                        $unitPrice = (float) ($item['price'] ?? $item['unit_price'] ?? $item['item_price'] ?? ($qty > 0 ? $itemSubtotal / $qty : 0));
                        if ($itemSubtotal <= 0 && $unitPrice > 0) {
                            $itemSubtotal = $unitPrice * $qty;
                        }
                        $hasVariant = !empty($item['variant_label']);
                        $hasSku = !empty($item['sku']);
                        ?>
                        <tr>
                            <td class="text-center"><?= $i + 1 ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($item['product_name'] ?? '-') ?></div>
                                <?php if ($hasVariant || $hasSku): ?>
                                    <div class="small text-muted">
                                        <?= e((string) ($item['variant_label'] ?? '')) ?>
                                        <?= $hasSku ? '[' . e($item['sku']) . ']' : '' ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end"><?= rupiah($unitPrice) ?></td>
                            <td class="text-center"><?= $qty ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($itemSubtotal) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted">Subtotal Produk</td>
                        <td class="text-end fw-semibold"><?= rupiah((float) ($order['subtotal'] ?? 0)) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Ongkos Kirim</td>
                        <td class="text-end fw-semibold"><?= rupiah((float) ($order['shipping_cost'] ?? 0)) ?></td>
                    </tr>
                    <?php if ((float) ($order['discount_amount'] ?? 0) > 0): ?>
                        <tr>
                            <td class="text-muted">Diskon <?= !empty($order['coupon_code']) ? '(' . e($order['coupon_code']) . ')' : '' ?></td>
                            <td class="text-end text-success fw-semibold">- <?= rupiah((float) $order['discount_amount']) ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr class="border-top">
                        <td class="fw-bold fs-6 pt-2">Total Pembayaran</td>
                        <td class="text-end fw-bold fs-6 text-primary pt-2"><?= rupiah((float) ($order['grand_total'] ?? 0)) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="border-top mt-4 pt-3 text-center text-muted small">
            Terima kasih telah berbelanja di <strong>TOKO GILANG</strong>. Invoice ini sah dan diterbitkan secara otomatis oleh sistem.
        </div>
    </div>
</div>

</body>
</html>