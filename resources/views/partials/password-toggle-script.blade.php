<script>
    (function () {
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            if (button.dataset.passwordToggleReady === '1') return;

            var field = button.closest('.password-field')?.querySelector('input');
            if (!field) return;

            button.dataset.passwordToggleReady = '1';
            var icon = button.querySelector('i');

            function setVisible(visible) {
                field.type = visible ? 'text' : 'password';
                if (icon) icon.className = visible ? 'fas fa-eye-slash' : 'fas fa-eye';
                button.setAttribute('aria-pressed', visible ? 'true' : 'false');
                button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
                button.setAttribute('title', visible ? 'Hide password' : 'Show password');
            }

            button.addEventListener('click', function () {
                setVisible(field.type === 'password');
            });
        });
    })();
</script>
