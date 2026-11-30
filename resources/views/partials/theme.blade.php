{{-- Applies the saved theme before first paint, then wires the light/dark
   switch and the auto button. Persisted under localStorage key bs-theme. --}}
<script>
    (function () {
        var STORAGE_KEY = 'bs-theme';

        function getPreferred() {
            return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }

        function storedTheme() {
            try {
                var value = localStorage.getItem(STORAGE_KEY);
                return value === 'dark' || value === 'light' || value === 'auto' ? value : null;
            } catch (e) {
                return null;
            }
        }

        if (storedTheme() === 'dark' || (storedTheme() !== 'light' && getPreferred() === 'dark')) {
            document.documentElement.setAttribute('data-bs-theme', 'dark');
        }

        function applyTheme(theme) {
            var active = theme === 'auto' ? getPreferred() : theme;
            document.documentElement.setAttribute('data-bs-theme', active);
            try { localStorage.setItem(STORAGE_KEY, theme); } catch (e) {}

            document.querySelectorAll('[data-bs-theme-value]').forEach(function (button) {
                button.classList.toggle('active', button.getAttribute('data-bs-theme-value') === theme);
            });

            document.querySelectorAll('[data-gh-theme-toggle]').forEach(function (button) {
                button.setAttribute('aria-pressed', active === 'dark' ? 'true' : 'false');
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-bs-theme-value]').forEach(function (button) {
                button.addEventListener('click', function () {
                    applyTheme(button.getAttribute('data-bs-theme-value'));
                });
            });

            document.querySelectorAll('[data-gh-theme-toggle]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var active = document.documentElement.getAttribute('data-bs-theme');
                    applyTheme(active === 'dark' ? 'light' : 'dark');
                });
            });

            applyTheme(storedTheme() || 'auto');

            if (!window.matchMedia) return;

            var media = window.matchMedia('(prefers-color-scheme: dark)');
            function onChange() {
                if (storedTheme() === 'auto') applyTheme('auto');
            }

            if (media.addEventListener) media.addEventListener('change', onChange);
            else if (media.addListener) media.addListener(onChange);
        });
    })();
</script>
