<?php
// 1. Page Configuration & Header Partial
$pageTitle = 'Bloom & Brew Café | Menu Catalog';
require __DIR__ . '/partials/header.php';

// 2. Multidimensional Associative Array (7 Café Items)
$menuItems = [
    [
        'name'     => 'Lavender Honey Oat Latte',
        'category' => 'Floral Espresso',
        'price'    => 185.00,
        'stock'    => 12,
    ],
    [
        'name'     => 'Rose Matcha Cream Cold Brew',
        'category' => 'Matcha Bar',
        'price'    => 210.00,
        'stock'    => 4, // Low Stock
    ],
    [
        'name'     => 'Blueberry Earl Grey Scone',
        'category' => 'Pastries',
        'price'    => 135.00,
        'stock'    => 0, // Out of Stock
    ],
    [
        'name'     => 'Vanilla Bean Cloud Cappuccino',
        'category' => 'Classic Coffee',
        'price'    => 165.00,
        'stock'    => 9,
    ],
    [
        'name'     => 'Pistachio Rosewater Croissant',
        'category' => 'Pastries',
        'price'    => 195.00,
        'stock'    => 2, // Low Stock
    ],
    [
        'name'     => 'Iced Butterfly Pea Chamomile Tea',
        'category' => 'Botanical Tea',
        'price'    => 150.00,
        'stock'    => 15,
    ],
    [
        'name'     => 'Strawberry Shortcake Tartlet',
        'category' => 'Desserts',
        'price'    => 220.00,
        'stock'    => 0, // Out of Stock
    ],
];

// 3. Custom Function #1: Currency Formatter
function formatPrice(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

// 4. Custom Function #2: Catalog Summary Calculator
function getMenuSummary(array $items): array
{
    $totalServings = 0;
    $totalValue = 0.0;
    $availableItems = 0;

    foreach ($items as $item) {
        $totalServings += $item['stock'];
        $totalValue += ($item['price'] * $item['stock']);
        if ($item['stock'] > 0) {
            $availableItems++;
        }
    }

    return [
        'total_items'     => count($items),
        'available_items' => $availableItems,
        'total_servings'  => $totalServings,
        'total_value'     => $totalValue,
    ];
}

// Compute menu metrics
$summary = getMenuSummary($menuItems);
?>

<!-- Catalog Header & Summary Bar -->
<section class="mb-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-800 dark:text-slate-100">Today's Café Menu</h1>
        <p class="text-slate-600 dark:text-slate-400 mt-1">Freshly brewed drinks and baked treats, updated dynamically from the server.</p>
    </div>

    <!-- Summary Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-mauve-dust/40 dark:border-mauve-dust/30 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-mauve-dust">Available Selections</p>
            <p class="text-2xl font-bold text-slate-800 dark:text-white mt-1">
                <?= $summary['available_items'] ?> <span class="text-sm font-normal text-slate-500 dark:text-slate-400">/ <?= $summary['total_items'] ?> menu items</span>
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-bluebell-frost/60 dark:border-bluebell-frost/30 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-bluebell-frost">Total Ready Servings</p>
            <p class="text-2xl font-bold text-forest-frolic dark:text-duck-egg mt-1">
                <?= number_format($summary['total_servings']) ?> <span class="text-sm font-normal text-slate-500 dark:text-slate-400">in kitchen</span>
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-green-beryl dark:border-duck-egg/30 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-green-beryl">Total Menu Value</p>
            <p class="text-2xl font-bold text-forest-frolic dark:text-green-beryl mt-1">
                <?= formatPrice($summary['total_value']) ?>
            </p>
        </div>
    </div>
</section>

<!-- Dynamic Menu Grid -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($menuItems as $item): ?>
        <?php
        $stock = $item['stock'];

        if ($stock === 0) {
            $badgeText  = 'Out of Stock';
            $badgeStyle = 'bg-mauve-dust/25 text-pink-800 border-mauve-dust dark:bg-mauve-dust/20 dark:text-pink-200 dark:border-mauve-dust/60';
            $cardStyle  = 'opacity-75';
        } elseif ($stock <= 5) {
            $badgeText  = "Low Stock ({$stock} left)";
            $badgeStyle = 'bg-bluebell-frost/30 text-indigo-900 border-bluebell-frost dark:bg-bluebell-frost/20 dark:text-indigo-200 dark:border-bluebell-frost/60';
            $cardStyle  = '';
        } else {
            $badgeText  = "In Stock ({$stock})";
            $badgeStyle = 'bg-green-beryl/60 text-teal-900 border-duck-egg dark:bg-duck-egg/20 dark:text-green-beryl dark:border-duck-egg/60';
            $cardStyle  = '';
        }
        ?>

        <article class="bg-white dark:bg-slate-800 rounded-2xl border border-duck-egg/40 dark:border-slate-700 shadow-sm p-6 flex flex-col justify-between transition hover:shadow-md hover:border-mauve-dust/60 <?= $cardStyle ?>">
            <div>
                <!-- Category & Availability Badge Row -->
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-forest-frolic dark:text-duck-egg bg-green-beryl/40 dark:bg-slate-700 px-2.5 py-1 rounded-md">
                        <?= htmlspecialchars($item['category']) ?>
                    </span>

                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full border <?= $badgeStyle ?>">
                        <?= htmlspecialchars($badgeText) ?>
                    </span>
                </div>

                <!-- Item Title -->
                <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100 leading-snug">
                    <?= htmlspecialchars($item['name']) ?>
                </h2>
            </div>

            <!-- Price Footer -->
            <div class="mt-6 pt-4 border-t border-venus-flower dark:border-slate-700 flex items-center justify-between">
                <span class="text-xs text-slate-400 uppercase font-medium">Price</span>
                <span class="text-xl font-extrabold text-forest-frolic dark:text-green-beryl">
                    <?= formatPrice($item['price']) ?>
                </span>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php
// 5. Footer Partial
require __DIR__ . '/partials/footer.php';
?>