// Drawer navigasi publik: <button data-drawer-open="id"> / <* data-drawer-close="id">
document.addEventListener('click', (e) => {
    const open = e.target.closest('[data-drawer-open]');
    const close = e.target.closest('[data-drawer-close]');
    if (open) document.getElementById(open.dataset.drawerOpen)?.classList.remove('hidden');
    if (close) document.getElementById(close.dataset.drawerClose)?.classList.add('hidden');
});
document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('[id$="-drawer"]').forEach((el) => el.classList.add('hidden'));
});

// Sidebar mobile (panel admin/kasir)
document.addEventListener('click', (e) => {
    const toggle = e.target.closest('[data-sidebar-toggle]');
    if (!toggle) return;

    document.getElementById('sidebar')?.classList.toggle('-translate-x-full');
    document.getElementById('sidebar-overlay')?.classList.toggle('hidden');
});

// Konfirmasi sebelum aksi berbahaya: <form data-confirm="Yakin?">
document.addEventListener('submit', (e) => {
    const message = e.target.getAttribute?.('data-confirm');
    if (message && !window.confirm(message)) {
        e.preventDefault();
    }
});

// Pratinjau foto produk: <input type="file" data-preview="#id-img">
document.addEventListener('change', (e) => {
    const input = e.target;
    const selector = input.getAttribute?.('data-preview');
    if (!selector || !input.files?.[0]) return;

    const img = document.querySelector(selector);
    if (!img) return;

    img.src = URL.createObjectURL(input.files[0]);
    img.classList.remove('hidden');
    document.querySelector(input.getAttribute('data-preview-placeholder'))?.classList.add('hidden');
});

// Banner notifikasi hilang sendiri setelah beberapa detik
document.querySelectorAll('[data-flash]').forEach((el) => {
    setTimeout(() => {
        el.style.transition = 'opacity .4s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 400);
    }, 5000);
});
