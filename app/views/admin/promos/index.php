<h4 class="fw-bold mb-1">Kupon Promo & Banner Beranda</h4>
<p class="text-muted small mb-4">Atur kode voucher diskon checkout dan spanduk promosi di halaman utama toko.</p>

<div class="row g-4">
    <!-- Kupon Promo -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-ticket-perforated text-primary me-1"></i> Kelola Kupon Diskon</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/promo/kupon') ?>" method="POST" class="bg-light p-3 rounded-3 border mb-3 small">
                    <?= csrf_field() ?>
                    <div class="row g-2 mb-2">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Kode Kupon</label>
                            <input type="text" name="code" class="form-control form-control-sm text-uppercase" placeholder="GILANG50" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tipe Diskon</label>
                            <select name="discount_type" class="form-select form-select-sm">
                                <option value="fixed">Nominal Tetap (Rp)</option>
                                <option value="percent">Persentase (%)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Nilai</label>
                            <input type="number" name="discount_value" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Min. Belanja (Rp)</label>
                            <input type="number" name="min_order_amount" class="form-control form-control-sm" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Maks. Potongan (Rp)</label>
                            <input type="number" name="max_discount_amount" class="form-control form-control-sm" placeholder="Opsional">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kuota Pakai</label>
                            <input type="number" name="usage_limit" class="form-control form-control-sm" value="50">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Berlaku Dari</label>
                            <input type="datetime-local" name="valid_from" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Berlaku Sampai</label>
                            <input type="datetime-local" name="valid_until" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <input type="hidden" name="is_active" value="1">
                    <button type="submit" class="btn btn-primary btn-sm w-100 mt-2">Buat Kupon Promo</button>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Diskon</th>
                                <th>Kuota</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($coupons as $cp): ?>
                                <tr>
                                    <td><strong class="text-primary"><?= e($cp['code']) ?></strong></td>
                                    <td>
                                        <?= $cp['discount_type'] === 'percent' ? $cp['discount_value'] . '%' : rupiah((float) $cp['discount_value']) ?>
                                        <div class="text-muted">Min: <?= rupiah((float) $cp['min_order_amount']) ?></div>
                                    </td>
                                    <td><?= (int) $cp['used_count'] ?> / <?= (int) $cp['usage_limit'] ?></td>
                                    <td class="text-end">
                                        <form action="<?= base_url('admin/promo/kupon/hapus/' . $cp['id']) ?>" method="POST" class="m-0">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" data-confirm="Hapus kupon ini?">&times;</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner Beranda -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-images text-primary me-1"></i> Kelola Banner Beranda</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/promo/banner') ?>" method="POST" enctype="multipart/form-data" class="bg-light p-3 rounded-3 border mb-3 small">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Judul Banner</label>
                        <input type="text" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Subjudul</label>
                        <input type="text" name="subtitle" class="form-control form-control-sm">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Gambar Banner</label>
                            <input type="file" name="image" class="form-control form-control-sm" accept="image/*" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">URL Tujuan</label>
                            <input type="text" name="link_url" class="form-control form-control-sm" value="/katalog">
                        </div>
                    </div>
                    <input type="hidden" name="is_active" value="1">
                    <button type="submit" class="btn btn-primary btn-sm w-100 mt-2">Unggah Banner</button>
                </form>

                <div class="d-flex flex-column gap-2">
                    <?php foreach ($banners as $bn): ?>
                        <div class="border rounded p-2 d-flex justify-content-between align-items-center small">
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= upload_url($bn['image_path']) ?>" alt="Banner" class="rounded object-fit-cover" style="width:64px;height:40px;">
                                <div>
                                    <div class="fw-semibold"><?= e($bn['title']) ?></div>
                                    <div class="text-muted"><?= e($bn['subtitle'] ?? '') ?></div>
                                </div>
                            </div>
                            <form action="<?= base_url('admin/promo/banner/hapus/' . $bn['id']) ?>" method="POST" class="m-0">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" data-confirm="Hapus banner ini?">&times;</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>