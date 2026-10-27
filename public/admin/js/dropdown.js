//============ dropdown js ============//
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.dropdown-btn');
    if (btn) {
        e.preventDefault();
        e.stopPropagation();

        const menu = btn.closest('.dropdown').querySelector('.dropdown-menu');
        if (!menu) return;

        // close others
        document.querySelectorAll('.dropdown-menu').forEach(function (m) {
            if (m !== menu) m.classList.remove('active');
        });

        menu.classList.toggle('active');
        return;
    }

    // click outside — close all
    document.querySelectorAll('.dropdown-menu').forEach(function (menu) {
        menu.classList.remove('active');
    });
});
