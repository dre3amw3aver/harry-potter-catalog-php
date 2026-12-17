<?php
$pageTitle = 'The Wizarding Supply Co.';

$products = [
    [
        'name' => 'House Pride Scarf',
        'category' => 'Housewear',
        'price' => 1290,
        'stock' => 12,
        'icon' => '🧣',
        'description' => 'A soft, two-tone knit scarf for showing your house colors.',
    ],
    [
        'name' => 'Feather Quill & Ink',
        'category' => 'Writing',
        'price' => 475,
        'stock' => 4,
        'icon' => '🪶',
        'description' => 'A feather quill with a bottle of midnight-blue writing ink.',
    ],
    [
        'name' => 'Pocket Potion Journal',
        'category' => 'Books & Paper',
        'price' => 680,
        'stock' => 0,
        'icon' => '📖',
        'description' => 'A compact, embossed notebook for recipes and curious notes.',
    ],
    [
        'name' => 'Moonlit Cauldron Mug',
        'category' => 'Drinkware',
        'price' => 890,
        'stock' => 8,
        'icon' => '☕',
        'description' => 'A sturdy ceramic mug for a warm cup after a long day of study.',
    ],
    [
        'name' => 'Owl Post Stationery Set',
        'category' => 'Writing',
        'price' => 540,
        'stock' => 3,
        'icon' => '✉️',
        'description' => 'Cream writing paper, envelopes, and a sheet of wax seals.',
    ],
    [
        'name' => 'Enchanted Wand Stand',
        'category' => 'Desk & Display',
        'price' => 1575,
        'stock' => 6,
        'icon' => '✨',
        'description' => 'A carved wooden display stand for a treasured wand or keepsake.',
    ],
    [
        'name' => 'Starlight Bookmark',
        'category' => 'Books & Paper',
        'price' => 320,
        'stock' => 15,
        'icon' => '🌙',
        'description' => 'A brass-finish bookmark with a tiny dangling star charm.',
    ],
    [
        'name' => 'Dragonhide Pencil Case',
        'category' => 'Desk & Display',
        'price' => 760,
        'stock' => 2,
        'icon' => '🐉',
        'description' => 'A roomy, textured case for quills, pencils, and small supplies.',
    ],
];

function formatPrice(float|int $amount): string
{
    return '₱' . number_format($amount, 2);
}

function summarizeCatalog(array $products): array
{
    $summary = ['units' => 0, 'value' => 0];

    foreach ($products as $product) {
        $summary['units'] += $product['stock'];
        $summary['value'] += $product['price'] * $product['stock'];
    }

    return $summary;
}

$catalogSummary = summarizeCatalog($products);

require __DIR__ . '/partials/header.php';
?>

<main class="page-shell">
    <section class="hero" aria-labelledby="page-heading">
        <div class="hero-copy">
            <p class="eyebrow"><span class="sparkle">✦</span> A little magic for everyday life</p>
            <h1 id="page-heading">Find your next<br><em>favourite</em> thing.</h1>
            <p class="hero-description">
                Thoughtful treasures for book lovers, curious minds, and witches and wizards in the making.
            </p>
            <a class="shop-link" href="#catalog">Explore the collection <span aria-hidden="true">↓</span></a>
        </div>
        <div class="hero-art" aria-hidden="true">
            <span class="orbit orbit-one"></span>
            <span class="orbit orbit-two"></span>
            <span class="hero-moon">☾</span>
            <span class="hero-star star-one">✦</span>
            <span class="hero-star star-two">✧</span>
            <span class="hero-star star-three">✦</span>
            <span class="hero-caption">made for<br>the curious</span>
        </div>
        <div class="hero-note">
            <span class="note-icon" aria-hidden="true">✧</span>
            <span>Small wonders,<br>well chosen.</span>
        </div>
    </section>

    <section class="catalog-section" id="catalog" aria-labelledby="catalog-heading">
        <div class="section-top">
            <div>
                <p class="eyebrow section-eyebrow">The shop catalogue</p>
                <h2 id="catalog-heading">Curiosities &amp; keepsakes</h2>
                <p class="section-intro">A few useful things with a hint of enchantment.</p>
            </div>
            <div class="inventory-summary" aria-label="Catalog summary">
                <span class="summary-label">On the shelves</span>
                <strong><?= number_format($catalogSummary['units']) ?> <span>items</span></strong>
                <span class="summary-value"><?= formatPrice($catalogSummary['value']) ?> total value</span>
            </div>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php if ($product['stock'] === 0): ?>
                    <?php $availability = 'Out of Stock'; ?>
                    <?php $stockClass = 'out'; ?>
                <?php elseif ($product['stock'] <= 5): ?>
                    <?php $availability = 'Low Stock'; ?>
                    <?php $stockClass = 'low'; ?>
                <?php else: ?>
                    <?php $availability = 'In Stock'; ?>
                    <?php $stockClass = 'in'; ?>
                <?php endif; ?>

                <article class="product-card">
                    <div class="product-art">
                        <span class="product-category"><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="product-icon" aria-hidden="true"><?= $product['icon'] ?></span>
                        <span class="art-sparkle" aria-hidden="true">✧</span>
                    </div>
                    <div class="product-details">
                        <div class="product-title-row">
                            <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <span class="stock-badge <?= $stockClass ?>"><?= $availability ?></span>
                        </div>
                        <p><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="product-footer">
                            <strong class="price"><?= formatPrice($product['price']) ?></strong>
                            <span class="stock-count"><?= number_format($product['stock']) ?> left</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <aside class="closing-note">
        <span aria-hidden="true">✦</span>
        <p>Everyday essentials, with a little room for wonder.</p>
        <span aria-hidden="true">✦</span>
    </aside>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
