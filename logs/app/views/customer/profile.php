<div class="container py-3">
    <h4 class="fw-bold mb-4"><i class="bi bi-person-gear me-2 text-primary"></i>Profil Akun & Buku Alamat</h4>

    <div class="row g-4">
        <!-- Kolom Kiri: Profil & Ubah Password -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Informasi Pribadi</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profil/update') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email (Tidak dapat diubah)</label>
                            <input type="email" class="form-control bg-light" value="<?= e($user['email'] ?? '') ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?= e($user['name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor WhatsApp / Telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Ubah Kata Sandi</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('profil/password') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-outline-primary btn-sm px-4">Perbarui Kata Sandi</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Buku Alamat Pengiriman -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Daftar Alamat Pengiriman</h6>
                    <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#formTambahAlamat">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Alamat
                    </button>
                </div>

                <!-- Form Tambah Alamat (Collapse) -->
                <div class="collapse border-bottom bg-light p-3" id="formTambahAlamat">
                    <form action="<?= base_url('alamat/simpan') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="row g-2 mb-2">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Label Alamat</label>
                                <input type="text" name="label" class="form-control form-control-sm" placeholder="Rumah / Kantor / Kost" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Nama Penerima</label>
                                <input type="text" name="recipient_name" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">No. HP Penerima</label>
                                <input type="text" name="phone" class="form-control form-control-sm" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Alamat Lengkap (Jalan, No. Rumah, RT/RW, Kelurahan)</label>
                            <textarea name="address_line" rows="2" class="form-control form-control-sm" required></textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Kota / Kabupaten</label>
                                <input type="text" name="city" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Provinsi</label>
                                <input type="text" name="province" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Kode Pos</label>
                                <input type="text" name="postal_code" class="form-control form-control-sm" required>
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_primary" value="1" id="setPrimaryCheck">
                            <label class="form-check-label small" for="setPrimaryCheck">Jadikan sebagai alamat utama pengiriman</label>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm">Simpan Alamat</button>
                    </form>
                </div>

                <div class="card-body">
                    <?php if (empty($addresses)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>
                            <p class="mb-0">Belum ada alamat pengiriman tersimpan.</p>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($addresses as $addr): ?>
                                <div class="border rounded-3 p-3 <?= $addr['is_primary'] ? 'border-primary bg-primary bg-opacity-10' : '' ?>">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div>
                                            <span class="badge bg-secondary me-1"><?= e($addr['label']) ?></span>
                                            <?php if ($addr['is_primary']): ?>
                                                <span class="badge bg-primary">Alamat Utama</span>
                                            <?php endif; ?>
                                            <strong class="ms-1"><?= e($addr['recipient_name']) ?></strong>
                                            <span class="text-muted small ms-1">(<?= e($addr['phone']) ?>)</span>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <?php if (!$addr['is_primary']): ?>
                                                <form action="<?= base_url('alamat/utama/' . $addr['id']) ?>" method="POST" class="m-0">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-primary btn-sm py-0 px-2">Set Utama</button>
                                                </form>
                                            <?php endif; ?>
                                            <form action="<?= base_url('alamat/hapus/' . $addr['id']) ?>" method="POST" class="m-0">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" data-confirm="Hapus alamat ini?">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <p class="mb-0 small text-dark mt-2">
                                        <?= e($addr['address_line']) ?>, <?= e($addr['city']) ?>, <?= e($addr['province']) ?> <?= e($addr['postal_code']) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>