<h4 class="fw-bold mb-1">Data Master TOKO GILANG</h4>
<p class="text-muted small mb-4">Kelola kategori perangkat komputer, merek, variasi spesifikasi/kapasitas, dan pilihan warna.</p>

<div class="row g-4">
    <!-- 1. Kategori -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-tags me-1 text-primary"></i> Kategori Perangkat</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/master/kategori') ?>" method="POST" class="row g-2 mb-3">
                    <?= csrf_field() ?>
                    <div class="col-5">
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Nama kategori..." required>
                    </div>
                    <div class="col-5">
                        <input type="text" name="description" class="form-control form-control-sm" placeholder="Deskripsi singkat...">
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">+</button>
                    </div>
                </form>

                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th>Produk</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($cat['name']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= (int) $cat['product_count'] ?> item</span></td>
                                <td class="text-end">
                                    <form action="<?= base_url('admin/master/kategori/hapus/' . $cat['id']) ?>" method="POST" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" data-confirm="Hapus kategori ini?">&times;</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 2. Merek -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-award me-1 text-primary"></i> Merek (Brand)</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/master/merek') ?>" method="POST" class="d-flex gap-2 mb-3">
                    <?= csrf_field() ?>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Nama merek (misal: Lenovo, MSI, Kingston)..." required>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Tambah</button>
                </form>

                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Merek</th>
                            <th>Produk</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($brands as $br): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($br['name']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= (int) $br['product_count'] ?> item</span></td>
                                <td class="text-end">
                                    <form action="<?= base_url('admin/master/merek/hapus/' . $br['id']) ?>" method="POST" class="m-0">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" data-confirm="Hapus merek ini?">&times;</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 3. Spesifikasi / Kapasitas -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-memory me-1 text-primary"></i> Varian Spesifikasi / Kapasitas</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/master/spesifikasi') ?>" method="POST" class="row g-2 mb-3">
                    <?= csrf_field() ?>
                    <div class="col-7">
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: RAM 16GB / 1TB SSD, 2TB..." required>
                    </div>
                    <div class="col-3">
                        <input type="number" name="sort_order" class="form-control form-control-sm" placeholder="Urutan" value="10">
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">+</button>
                    </div>
                </form>

                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($specs as $sp): ?>
                        <span class="badge bg-light text-dark border d-inline-flex align-items-center gap-2 py-2 px-3">
                            <?= e($sp['name']) ?>
                            <form action="<?= base_url('admin/master/spesifikasi/hapus/' . $sp['id']) ?>" method="POST" class="m-0">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-close" style="font-size:0.6rem;" data-confirm="Hapus spesifikasi ini?"></button>
                            </form>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Warna -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-palette me-1 text-primary"></i> Varian Warna Perangkat</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/master/warna') ?>" method="POST" class="row g-2 mb-3">
                    <?= csrf_field() ?>
                    <div class="col-7">
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Nama warna (misal: Space Gray)..." required>
                    </div>
                    <div class="col-3">
                        <input type="color" name="hex_code" class="form-control form-control-sm form-control-color w-100" value="#1e293b">
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">+</button>
                    </div>
                </form>

                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($colors as $cl): ?>
                        <span class="badge bg-light text-dark border d-inline-flex align-items-center gap-2 py-2 px-3">
                            <span class="rounded-circle border" style="width:12px;height:12px;background:<?= e($cl['hex_code']) ?>;"></span>
                            <?= e($cl['name']) ?>
                            <form action="<?= base_url('admin/master/warna/hapus/' . $cl['id']) ?>" method="POST" class="m-0">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-close" style="font-size:0.6rem;" data-confirm="Hapus warna ini?"></button>
                            </form>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>