<!-- Floating Chatbot Widget TOKO GILANG -->
<div id="tg-chatbot-wrapper" style="position: fixed; bottom: 22px; right: 22px; z-index: 1050; font-family: inherit;">
    <!-- Kotak Chat -->
    <div id="tg-chatbot-box" class="card shadow-lg border-0 d-none" style="width: 340px; max-width: calc(100vw - 36px); border-radius: 14px; overflow: hidden; margin-bottom: 12px;">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-2 px-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-robot fs-5"></i>
                <div>
                    <div class="fw-bold small mb-0">Asisten TOKO GILANG</div>
                    <div style="font-size: 11px; opacity: 0.85;">Online • Cek Stok &amp; Pesanan</div>
                </div>
            </div>
            <button type="button" id="tg-chatbot-close" class="btn btn-sm text-white p-0 border-0" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div id="tg-chatbot-messages" class="card-body bg-light p-3" style="height: 300px; overflow-y: auto; font-size: 13.5px;">
            <div class="bg-white border rounded-3 p-2 mb-2 shadow-sm">
                Halo! Ada yang bisa saya bantu? Ketik nama produk (misal: <strong>laptop</strong>, <strong>ssd</strong>) atau nomor pesanan Anda (<strong>TG-...</strong>).
            </div>
        </div>

        <div class="card-footer bg-white p-2 border-top">
            <form id="tg-chatbot-form" class="d-flex gap-1">
                <input type="text" id="tg-chatbot-input" class="form-control form-control-sm" placeholder="Tulis pertanyaan..." autocomplete="off">
                <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Tombol Bulat Pemicu -->
    <div class="text-end">
        <button type="button" id="tg-chatbot-toggle" class="btn btn-primary rounded-pill shadow px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-chat-dots-fill fs-5"></i>
            <span class="small fw-semibold">Tanya Toko</span>
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('tg-chatbot-toggle');
    const closeBtn = document.getElementById('tg-chatbot-close');
    const chatBox = document.getElementById('tg-chatbot-box');
    const form = document.getElementById('tg-chatbot-form');
    const input = document.getElementById('tg-chatbot-input');
    const messages = document.getElementById('tg-chatbot-messages');

    const appendBubble = (text, isUser = false) => {
        const div = document.createElement('div');
        div.className = isUser
            ? 'bg-primary text-white rounded-3 p-2 mb-2 ms-auto shadow-sm'
            : 'bg-white border rounded-3 p-2 mb-2 shadow-sm';
        div.style.maxWidth = '85%';
        div.style.whiteSpace = 'pre-line';
        div.textContent = text;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    };

    toggleBtn?.addEventListener('click', () => {
        chatBox.classList.toggle('d-none');
        if (!chatBox.classList.contains('d-none')) input.focus();
    });

    closeBtn?.addEventListener('click', () => chatBox.classList.add('d-none'));

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        appendBubble(text, true);
        input.value = '';

        try {
            const res = await fetch('<?= base_url('chatbot/tanya') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });
            const data = await res.json();
            appendBubble(data.reply || 'Maaf, saya belum memahami pertanyaan tersebut.');
        } catch (err) {
            appendBubble('Maaf, koneksi ke asisten gagal. Silakan coba lagi.');
        }
    });
});
</script>