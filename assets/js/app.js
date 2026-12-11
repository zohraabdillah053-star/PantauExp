/* PantauExp — interaksi UI */

document.addEventListener('DOMContentLoaded', () => {
    // Render ikon Lucide
    if (window.lucide) {
        lucide.createIcons();
    }

    // Sidebar mobile
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('sidebarToggle');

    const openSidebar = () => {
        sidebar?.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
    };
    const closeSidebar = () => {
        sidebar?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
    };

    toggle?.addEventListener('click', openSidebar);
    overlay?.addEventListener('click', closeSidebar);

    // Auto-hilangkan pesan flash setelah 5 detik
    const flash = document.getElementById('flashMessage');
    if (flash) {
        setTimeout(() => {
            flash.style.transition = 'opacity .4s ease, transform .4s ease';
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-6px)';
            setTimeout(() => flash.remove(), 400);
        }, 5000);
    }

    // Konfirmasi hapus
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirm || 'Yakin ingin melanjutkan?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Hitung mundur karakter catatan
    const notes = document.getElementById('notes');
    const counter = document.getElementById('notesCounter');
    if (notes && counter) {
        const update = () => { counter.textContent = `${notes.value.length}/500`; };
        notes.addEventListener('input', update);
        update();
    }
});
