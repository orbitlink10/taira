(() => {
    const menu = document.querySelector('.taira-menu-toggle');
    const navigation = document.querySelector('.taira-navigation');
    menu?.addEventListener('click', () => {
        const open = menu.getAttribute('aria-expanded') !== 'true';
        menu.setAttribute('aria-expanded', String(open));
        navigation?.classList.toggle('is-open', open);
    });
    document.querySelectorAll('.taira-submenu-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const open = button.getAttribute('aria-expanded') !== 'true';
            button.setAttribute('aria-expanded', String(open));
            button.parentElement.classList.toggle('is-open', open);
        });
    });
    const search = document.querySelector('#taira-search');
    const closeSearch = () => {
        if (search) search.hidden = true;
        document.querySelectorAll('.taira-search-toggle').forEach(button => button.setAttribute('aria-expanded', 'false'));
    };
    document.querySelectorAll('.taira-search-toggle').forEach(button => {
        button.addEventListener('click', () => {
            if (!search) return;
            const open = search.hidden;
            search.hidden = !open;
            document.querySelectorAll('.taira-search-toggle').forEach(toggle => toggle.setAttribute('aria-expanded', String(open)));
            if (open) { search.scrollIntoView({block: 'nearest'}); search.querySelector('input')?.focus(); }
        });
    });
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        closeSearch();
        navigation?.classList.remove('is-open');
        menu?.setAttribute('aria-expanded', 'false');
    });
})();
