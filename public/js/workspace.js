document.addEventListener('DOMContentLoaded', () => {
    // Progressively enhanced: navigation remains visible if JavaScript is unavailable.
    document.querySelectorAll('.sidebar').forEach((sidebar, index) => {
        const header = sidebar.querySelector('.sidebar-header');
        const navigation = sidebar.querySelector('.custom-nav');
        if (!header || !navigation) return;
        navigation.id = `workspace-navigation-${index}`;
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'workspace-menu-toggle';
        toggle.textContent = 'Menu';
        toggle.setAttribute('aria-controls', navigation.id);
        toggle.setAttribute('aria-expanded', 'false');
        toggle.addEventListener('click', () => {
            const open = sidebar.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
        header.append(toggle);
        sidebar.classList.add('has-mobile-menu');
        navigation.querySelectorAll('a').forEach(link => {
            if (new URL(link.href).pathname === window.location.pathname) {
                link.classList.add('active');
                link.setAttribute('aria-current', 'page');
            }
        });
        sidebar.addEventListener('keydown', event => {
            if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
                sidebar.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
    });
    document.querySelectorAll('[data-password-toggle]').forEach(toggle => {
        toggle.addEventListener('click', () => {
            const input = document.getElementById(toggle.dataset.passwordToggle);
            if (!input) return;
            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(reveal));
            toggle.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
            toggle.querySelector('i').className = reveal ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
});
