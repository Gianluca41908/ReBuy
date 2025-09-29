<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>

    <!-- Applico subito il tema salvato per evitare flash -->
    <script>
        (function applySavedThemeEarly() {
            const saved = localStorage.getItem('theme');
            if (saved === 'light') {
                document.documentElement.classList.add('light-mode');
            } else if (saved === 'dark') {
                document.documentElement.classList.remove('light-mode');
            } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
                document.documentElement.classList.add('light-mode');
            }
        })();
    </script>

    @vite (['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bgf">
    <main class="min-vh-100 d-flex flex-column">
        <x-navbar />
        <x-header title="{{ $title }}" />
        <div class="flex-grow-1">
            {{ $slot }}
        </div>
        <div>
            <x-footer />
        </div>
    </main>

    <!-- Gestione checkbox + tema -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const checkbox = document.getElementById("toggle--daynight");

            // Ripristino stato della checkbox in base al tema salvato
            const savedTheme = localStorage.getItem("theme");
            if (savedTheme === "light") {
                document.documentElement.classList.add("light-mode");
                checkbox.checked = true;
            } else {
                document.documentElement.classList.remove("light-mode");
                checkbox.checked = false;
            }

            // Cambio tema al toggle
            checkbox.addEventListener("change", function() {
                if (checkbox.checked) {
                    document.documentElement.classList.add("light-mode");
                    localStorage.setItem("theme", "light");
                } else {
                    document.documentElement.classList.remove("light-mode");
                    localStorage.setItem("theme", "dark");
                }
                updateToggleText();
            });

            function updateToggleText() {
                const toggleText = document.getElementById("toggle-text");
                if (!toggleText) return;
                const isLight = document.documentElement.classList.contains("light-mode");
                toggleText.textContent = isLight ? "Dark Mode" : "Light Mode";
            }

            updateToggleText();
        });
    </script>
</body>

</html>
