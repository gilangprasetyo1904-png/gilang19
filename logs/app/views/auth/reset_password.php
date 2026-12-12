<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-1">Atur Ulang Kata Sandi</h4>
                        <p class="text-muted small">Masukkan email dan nomor telepon terdaftar untuk membuat sandi baru</p>
                    </div>

                    <form action="<?= base_url('reset-password') ?>" method="POST" data-prevent-double>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Terdaftar</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Nomor Telepon Terdaftar</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="<?= old('phone') ?>" placeholder="0812xxxxxxxx" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Kata Sandi Baru</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Simpan Kata Sandi Baru</button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="<?= base_url('login') ?>" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke halaman masuk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>