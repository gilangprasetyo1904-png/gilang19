<div class="row mb-4">
    <div class="col-6">
        <div class="text-muted small text-uppercase fw-bold">Kepada Yth (Penerima):</div>
        <div class="fw-bold"><?= e($order['customer_name']) ?></div>
        <div class="small"><?= nl2br(e($order['address_snapshot'])) ?></div>
    </div>
    <div class="col-6 text-end">
        <div class="text-muted small text-uppercase fw-bold">Detail Transaksi:</div>
        <div class="fw-bold fs-5"><?= e($order['order_number']) ?></div>
        <div class="small">Tanggal: <?= format_date($order['created_at']) ?></div>
        <div class="small">Kurir: <?= e($order['courier_name']) ?> (<?= e($order['service_name']) ?>)</div>
        <?php if (!empty($shipment['tracking_number'])): ?>
            <div class="small fw-bold">No. Resi: <?= e($shipment['tracking_number']) ?></div>
        <?php endif; ?>
    </div>
</div>

<table class="table table-bordered align-middle small mb-4">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Nama Perangkat / Produk</th>
            <th>Varian</th>
            <th class="text-end">Harga Satuan</th>
            <th class="text-center">Qty</th>
            <th class="text-end">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $idx => $it): ?>
            <tr>
                <td><?= $idx + 1 ?></td>
                <td class="fw-semibold"><?= e($it['product_name']) ?></td>
                <td><?= e($it['variant_label']) ?></td>
                <td class="text-end"><?= rupiah((float) $it['unit_price']) ?></td>
                <td class="text-center"><?= (int) $it['quantity'] ?></td>
                <td class="text-end"><?= rupiah((float) $it['subtotal']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" class="text-end">Subtotal Produk</td>
            <td class="text-end"><?= rupiah((float) $order['subtotal']) ?></td>
        </tr>
        <tr>
            <td colspan="5" class="text-end">Ongkos Kirim</td>
            <td class="text-end"><?= rupiah((float) $order['shipping_cost']) ?></td>
        </tr>
        <?php if ($order['discount_amount'] > 0): ?>
            <tr>
                <td colspan="5" class="text-end">Diskon Promo</td>
                <td class="text-end">- <?= rupiah((float) $order['discount_amount']) ?></td>
            </tr>
        <?php endif; ?>
        <tr class="table-light">
            <td colspan="5" class="text-end fw-bold">TOTAL PEMBAYARAN</td>
            <td class="text-end fw-bold"><?= rupiah((float) $order['grand_total']) ?></td>
        </tr>
    </tfoot>
</table>

<div class="row small text-muted mt-4">
    <div class="col-8">
        <strong>Catatan Garansi TOKO GILANG:</strong>
        <p class="mb-0">Simpan invoice ini sebagai bukti pembelian sah untuk klaim garansi resmi perangkat. Pastikan segel garansi tidak rusak.</p>
    </div>
    <div class="col-4 text-center">
        <div>Hormat Kami,</div>
        <div class="mt-4 fw-bold text-dark">Admin TOKO GILANG</div>
    </div>
</div>