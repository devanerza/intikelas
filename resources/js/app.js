import './bootstrap';

const drawer = document.getElementById('mobile-drawer');
const menuBtn = document.getElementById('menu-btn');

if (drawer && menuBtn) {
    const open = () => {
        drawer.classList.remove('hidden');
        menuBtn.setAttribute('aria-expanded', 'true');
        drawer.querySelector('button')?.focus();
    };
    const close = () => {
        drawer.classList.add('hidden');
        menuBtn.setAttribute('aria-expanded', 'false');
        menuBtn.focus();
    };

    menuBtn.addEventListener('click', open);
    drawer.querySelectorAll('[data-drawer-close]').forEach((el) => el.addEventListener('click', close));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !drawer.classList.contains('hidden')) close();
    });
}

