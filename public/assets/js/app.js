document.addEventListener('DOMContentLoaded', () => {
    // 1. Pratinjau Gambar Otomatis Sebelum Upload (Bukti Bayar / Foto Produk)
    document.querySelectorAll('input[type="file"][accept*="image"]').forEach((input) => {
        input.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;

            let preview = input.parentElement.querySelector('.img-upload-preview');
            if (!preview) {
                preview = document.createElement('img');
                preview.className = 'img-upload-preview img-thumbnail mt-2 d-block';
                preview.style.maxHeight = '160px';
                input.parentElement.appendChild(preview);
            }
            preview.src = URL.createObjectURL(file);
        });
    });

    // 2. Auto-dismiss alert setelah 5 detik
    document.querySelectorAll('.alert-dismissible').forEach((alertEl) => {
        setTimeout(() => {
            if (window.bootstrap?.Alert) {
                bootstrap.Alert.getOrCreateInstance(alertEl).close();
            }
        }, 5000);
    });
});