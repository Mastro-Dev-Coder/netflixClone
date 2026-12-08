import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const themeToggle = document.getElementById('theme-toggle');
    const moonIcon = document.getElementById('moon-icon');
    const sunIcon = document.getElementById('sun-icon');
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const nav = document.getElementById('site-navbar');
    const profileToggle = document.querySelector('[data-profile-menu-toggle]');
    const profileMenu = document.querySelector('[data-profile-menu]');

    const setTheme = (theme) => {
        body.classList.toggle('light', theme === 'light');
        body.classList.toggle('dark', theme !== 'light');

        if (moonIcon && sunIcon) {
            moonIcon.classList.toggle('hidden', theme === 'light');
            sunIcon.classList.toggle('hidden', theme !== 'light');
        }
    };

    const savedTheme = localStorage.getItem('theme') || 'dark';
    setTheme(savedTheme);

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const nextTheme = body.classList.contains('light') ? 'dark' : 'light';
            localStorage.setItem('theme', nextTheme);
            setTheme(nextTheme);
        });
    }

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    if (profileToggle && profileMenu) {
        profileToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            profileMenu.classList.toggle('hidden');
        });

        profileMenu.addEventListener('click', (event) => event.stopPropagation());

        document.addEventListener('click', () => {
            profileMenu.classList.add('hidden');
        });
    }

    if (nav) {
        const onScroll = () => {
            nav.classList.toggle('shadow-xl', window.scrollY > 24);
        };

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
});
