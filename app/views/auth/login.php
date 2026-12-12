<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;">
                            <i class="bi bi-pc-display-horizontal fs-3"></i>
                        </div>
                       <h4 class="fw-bold mb-1">Masuk ke TOKO GILANG</h4>
                        <p class="text-muted small">Silakan masuk untuk mengelola pesanan atau panel admin</p>
                    </div>

                    <form action="<?= base_url('login') ?>" method="POST" data-prevent-double>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required autofocus>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                                <a href="<?= base_url('reset-password') ?>" class="small text-decoration-none">Lupa kata sandi?</a>
                            </div>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mt-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="small text-muted mb-0">Belum punya akun? <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none">Daftar Pelanggan Baru</a></p>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded-3 border small text-muted">
                        <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle me-1"></i> Akun Demo Seeder:</div>
                        <div><strong>Admin:</strong> admin@tokogilang.local / <code>password</code></div>
                        <div><strong>Pelanggan:</strong> pelanggan@tokogilang.local / <code>password</code></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>