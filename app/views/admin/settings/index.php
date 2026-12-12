<h4 class="fw-bold mb-1">Pengaturan Sistem & Log Aktivitas</h4>
<p class="text-muted small mb-4">Kelola profil toko, rekening pembayaran, layanan ekspedisi, dan audit aktivitas.</p>

<div class="row g-4">
    <!-- Identitas Toko -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Identitas Toko</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/pengaturan/toko') ?>" method="POST" class="small">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Nama Toko</label>
                        <input type="text" name="store_name" class="form-control form-control-sm" value="<?= e($settings['store_name'] ?? 'TOKO GILANG') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Slogan / Tagline</label>
                        <input type="text" name="store_tagline" class="form-control form-control-sm" value="<?= e($settings['store_tagline'] ?? '') ?>">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Email Toko</label>
                            <input type="email" name="store_email" class="form-control form-control-sm" value="<?= e($settings['store_email'] ?? '') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Telepon / WhatsApp</label>
                            <input type="text" name="store_phone" class="form-control form-control-sm" value="<?= e($settings['store_phone'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Alamat Lengkap Toko</label>
                        <textarea name="store_address" rows="2" class="form-control form-control-sm"><?= e($settings['store_address'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Batas Peringatan Stok Menipis</label>
                        <input type="number" name="low_stock_threshold" class="form-control form-control-sm" value="<?= e($settings['low_stock_threshold'] ?? '5') ?>">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Pengaturan Toko</button>
                </form>
            </div>
        </div>

        <!-- Log Aktivitas -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Log Aktivitas Administrator</h6>
            </div>
            <div class="table-responsive" style="max-height:320px;">
                <table class="table table-sm small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Admin</th>
                            <th>Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $lg): ?>
                            <tr>
                                <td class="text-muted"><?= format_date($lg['created_at']) ?></td>
                                <td class="fw-semibold"><?= e($lg['user_name'] ?? 'Admin') ?></td>
                                <td><?= e($lg['description']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Rekening & Ekspedisi -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Metode Pembayaran (Rekening / E-Wallet)</h6>
            </div>
            <div class="card-body small">
                <form action="<?= base_url('admin/pengaturan/pembayaran') ?>" method="POST" class="row g-2 bg-light p-2 rounded border mb-3">
                    <?= csrf_field() ?>
                    <div class="col-4">
                        <input type="text" name="bank_name" class="form-control form-control-sm" placeholder="Nama Bank/Wallet" required>
                    </div>
                    <div class="col-4">
                        <input type="text" name="account_number" class="form-control form-control-sm" placeholder="No. Rekening" required>
                    </div>
                    <div class="col-4">
                        <input type="text" name="account_holder" class="form-control form-control-sm" placeholder="Atas Nama" required>
                    </div>
                    <div class="col-9">
                        <input type="text" name="instructions" class="form-control form-control-sm" placeholder="Instruksi transfer...">
                    </div>
                    <div class="col-3">
                        <input type="hidden" name="is_active" value="1">
                        <button type="submit" class="btn btn-dark btn-sm w-100">Tambah</button>
                    </div>
                </form>

                <ul class="list-group list-group-flush">
                    <?php foreach ($paymentMethods as $pm): ?>
                        <li class="list-group-item px-0">
                            <strong><?= e($pm['bank_name']) ?></strong> — <code><?= e($pm['account_number']) ?></code> (a.n. <?= e($pm['account_holder']) ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Layanan Kurir & Ongkos Kirim</h6>
            </div>
            <div class="card-body small">
                <form action="<?= base_url('admin/pengaturan/pengiriman') ?>" method="POST" class="row g-2 bg-light p-2 rounded border mb-3">
                    <?= csrf_field() ?>
                    <div class="col-3">
                        <input type="text" name="courier_name" class="form-control form-control-sm" placeholder="Kurir (JNE)" required>
                    </div>
                    <div class="col-3">
                        <input type="text" name="service_name" class="form-control form-control-sm" placeholder="Layanan (REG)" required>
                    </div>
                    <div class="col-3">
                        <input type="text" name="estimated_days" class="form-control form-control-sm" placeholder="2-3 Hari" required>
                    </div>
                    <div class="col-3">
                        <input type="number" name="cost_per_kg" class="form-control form-control-sm" placeholder="Tarif/kg" required>
                    </div>
                    <div class="col-12">
                        <input type="hidden" name="is_active" value="1">
                        <button type="submit" class="btn btn-dark btn-sm w-100">Tambah Layanan Kurir</button>
                    </div>
                </form>

                <ul class="list-group list-group-flush">
                    <?php foreach ($shippingMethods as $sm): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span><strong><?= e($sm['courier_name']) ?></strong> — <?= e($sm['service_name']) ?> (<?= e($sm['estimated_days']) ?>)</span>
                            <span class="fw-semibold"><?= rupiah((float) $sm['cost_per_kg']) ?>/kg</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>