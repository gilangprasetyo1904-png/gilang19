<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-1">Buat Akun Pelanggan</h4>
                        <p class="text-muted small">Nikmati kemudahan belanja laptop, SSD & aksesoris komputer</p>
                    </div>

                    <form action="<?= base_url('register') ?>" method="POST" data-prevent-double>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= old('name') ?>" placeholder="Contoh: Gilang Prasetyo" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">No. WhatsApp / Telepon</label>
                                <input type="text" id="phone" name="phone" class="form-control" value="<?= old('phone') ?>" placeholder="0812xxxxxxxx" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold">Ulangi Kata Sandi</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ketik ulang kata sandi" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="small text-muted mb-0">Sudah memiliki akun? <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>