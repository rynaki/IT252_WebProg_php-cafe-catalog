<?php
$pageTitle = $pageTitle ?? 'Bloom & Brew Café';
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
</head>
<body class="bg-venus-flower/60 text-slate-700 flex flex-col min-h-screen antialiased">

    <!-- Top Navigation -->
    <header class="bg-forest-frolic text-white shadow-sm border-b-4 border-mauve-dust">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center space-x-2">
                <span class="text-2xl">🌸</span>
                <span class="text-xl font-bold tracking-wide">Bloom &amp; Brew <span class="font-light text-green-beryl">Café</span></span>
            </div>
            <span class="text-xs uppercase tracking-wider bg-white/20 text-white px-3 py-1 rounded-full">
                Seasonal Menu &amp; Pastries
            </span>
        </div>
    </header>

    <!-- Main Content Wrapper -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 py-8">