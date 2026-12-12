document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.querySelector('.admin-wrapper');
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const closeBtn = document.getElementById('closeSidebarBtn');

    if (toggleBtn && wrapper) {
        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                wrapper.classList.toggle('sidebar-open');
            } else {
                wrapper.classList.toggle('sidebar-collapsed');
            }
        });
    }

    if (closeBtn && wrapper) {
        closeBtn.addEventListener('click', () => {
            wrapper.classList.remove('sidebar-open');
        });
    }

    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (e) => {
            const message = el.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });

    document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const target = document.querySelector(input.getAttribute('data-preview'));
            if (!target || !input.files || !input.files[0]) {
                return;
            }
            const reader = new FileReader();
            reader.onload = (ev) => {
                target.src = ev.target.result;
                target.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        });
    });
});