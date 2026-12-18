</main>

    <!-- Footer -->
    <footer class="bg-white/80 dark:bg-slate-800/80 border-t border-duck-egg/50 dark:border-slate-700 mt-12 transition-colors duration-200">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col sm:flex-row items-center justify-between text-sm text-slate-500 dark:text-slate-400">
            <p>&copy; <?= date('Y') ?> Bloom &amp; Brew Café. All rights reserved.</p>
            <p class="mt-2 sm:mt-0 text-forest-frolic dark:text-duck-egg font-medium">Powered by PHP <?= phpversion() ?> &amp; Tailwind CSS</p>
        </div>
    </footer>

    <!-- Dark Mode Toggle Logic -->
    <script>
        const toggleBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');
        const themeText = document.getElementById('theme-text');
        const htmlEl = document.documentElement;

        function updateToggleUI() {
            const isDark = htmlEl.classList.contains('dark');
            themeIcon.textContent = isDark ? '☀️' : '🌙';
            themeText.textContent = isDark ? 'Light' : 'Dark';
        }

        updateToggleUI();

        toggleBtn.addEventListener('click', () => {
            htmlEl.classList.toggle('dark');
            localStorage.setItem('theme', htmlEl.classList.contains('dark') ? 'dark' : 'light');
            updateToggleUI();
        });
    </script>

</body>
</html>