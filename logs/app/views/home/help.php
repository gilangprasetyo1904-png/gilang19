<div class="container py-3">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-1">Pusat Bantuan & FAQ TOKO GILANG</h4>
                <p class="text-muted small mb-4">Panduan berbelanja perangkat komputer, metode pembayaran, pengiriman, dan prosedur klaim garansi.</p>

                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                1. Bagaimana cara memesan produk di TOKO GILANG?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-muted">
                                Pilih produk komputer atau aksesoris yang diinginkan, tentukan varian spesifikasi/kapasitas dan warna, lalu klik <strong>Tambah ke Keranjang</strong>. Masuk ke akun pelanggan Anda, buka halaman <strong>Checkout</strong>, pilih alamat pengiriman dan kurir, lalu selesaikan pembayaran dan unggah bukti transfer pada halaman detail pesanan.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                2. Apakah semua laptop dan komponen bergaransi resmi?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-muted">
                                Ya. Seluruh produk di TOKO GILANG merupakan barang baru 100% original dengan garansi resmi distributor Indonesia (Acer, Asus, Samsung, Seagate, Logitech, LG, TP-Link). Simpan invoice pembelian yang dapat diunduh/dicetak pada menu Pesanan Saya.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                3. Bagaimana keamanan pengiriman untuk laptop dan monitor?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body small text-muted">
                                Setiap pengiriman perangkat elektronik dilapisi bubble wrap tebal berlapis serta stiker fragile tanpa biaya tambahan. Nomor resi pengiriman akan langsung tampil di halaman Pesanan Saya segera setelah paket diserahkan ke pihak ekspedisi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-primary text-white">
                <h5 class="fw-bold mb-3"><i class="bi bi-headset me-2"></i>Hubungi Layanan Pelanggan</h5>
                <p class="small opacity-75 mb-4">Butuh rekomendasi spesifikasi laptop atau bantuan terkait pesanan Anda? Tim kami siap membantu pada jam operasional Senin – Sabtu (08.00 – 20.00 WIB).</p>

                <ul class="list-unstyled small mb-0 d-flex flex-column gap-3">
                    <li>
                        <div class="opacity-75">Alamat Toko Fisik:</div>
                        <div class="fw-semibold"><?= e($settings['store_address'] ?? 'Jl. Teknologi No. 28, Palembang') ?></div>
                    </li>
                    <li>
                        <div class="opacity-75">WhatsApp / Telepon:</div>
                        <div class="fw-semibold"><?= e($settings['store_phone'] ?? '+62 812-3456-7890') ?></div>
                    </li>
                    <li>
                        <div class="opacity-75">Email Dukungan:</div>
                        <div class="fw-semibold"><?= e($settings['store_email'] ?? 'support@tokogilang.local') ?></div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>