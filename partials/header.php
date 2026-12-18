<?php
$pageTitle =$pageTitle ?? 'Bloom & Brew Café';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'mauve-dust': '#CB96BA',
                        'bluebell-frost': '#B0B3D6',
                        'venus-flower': '#E0E4E7',
                        'green-beryl': '#D0DDC4',
                        'duck-egg': '#9BBCAC',
                        'forest-frolic': '#77A39A',
                    }
                }
            }
        }
    </script>
    <!-- Prevent flash of wrong theme on page reload -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-venus-flower/60 dark:bg-slate-900 text-slate-700 dark:text-slate-200 flex flex-col min-h-screen antialiased transition-colors duration-200">

    <!-- Top Navigation -->
    <header class="bg-forest-frolic dark:bg-slate-800 text-white shadow-sm border-b-4 border-mauve-dust">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center space-x-2">
                <span class="text-2xl">🌸</span>
                <span class="text-xl font-bold tracking-wide">Bloom &amp; Brew <span class="font-light text-green-beryl">Café</span></span>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs uppercase tracking-wider bg-white/20 dark:bg-slate-700 text-white px-3 py-1 rounded-full">
                    Seasonal Menu &amp; Pastries
                </span>

                <!-- Dark Mode Toggle Button -->
                <button id="theme-toggle" type="button"
                    class="text-xs font-semibold px-3 py-1.5 rounded-full bg-white/20 hover:bg-white/30 dark:bg-slate-700 dark:hover:bg-slate-600 transition flex items-center gap-1.5 cursor-pointer">
                    <span id="theme-icon">🌙</span>
                    <span id="theme-text">Dark</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Wrapper -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 py-8">