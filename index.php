<?php
$pageTitle = 'The Wizarding Bookshop';

$products = [
    [
        'name' => 'The Standard Book of Spells (Grade 1)',
        'category' => 'Spellcraft',
        'price' => 780,
        'stock' => 12,
        'icon' => '📕',
        'description' => 'A beginner-friendly guide to everyday charms and practical spellwork.',
    ],
    [
        'name' => 'Magical Drafts and Potions',
        'category' => 'Potions',
        'price' => 925,
        'stock' => 4,
        'icon' => '🧪',
        'description' => 'A well-loved reference for readers curious about potion-making.',
    ],
    [
        'name' => 'Fantastic Beasts and Where to Find Them',
        'category' => 'Magical Creatures',
        'price' => 1125,
        'stock' => 0,
        'icon' => '🐉',
        'description' => 'An illustrated field guide to the fascinating creatures of the wizarding world.',
    ],
    [
        'name' => 'Quidditch Through the Ages',
        'category' => 'Wizarding History',
        'price' => 850,
        'stock' => 8,
        'icon' => '📘',
        'description' => 'A spirited history of the beloved broomstick sport and its traditions.',
    ],
    [
        'name' => 'The Tales of Beedle the Bard',
        'category' => 'Magical Tales',
        'price' => 690,
        'stock' => 3,
        'icon' => '📗',
        'description' => 'A collection of enchanting folk tales treasured by wizarding families.',
    ],
    [
        'name' => 'A Beginner’s Guide to Transfiguration',
        'category' => 'Spellcraft',
        'price' => 1200,
        'stock' => 6,
        'icon' => '✨',
        'description' => 'An approachable introduction to the art of magical transformation.',
    ],
    [
        'name' => 'Hogwarts: A History',
        'category' => 'Wizarding History',
        'price' => 1540,
        'stock' => 15,
        'icon' => '📙',
        'description' => 'Explore the storied halls, traditions, and secrets of a famous wizarding school.',
    ],
    [
        'name' => 'Advanced Potion-Making',
        'category' => 'Potions',
        'price' => 980,
        'stock' => 2,
        'icon' => '⚗️',
        'description' => 'A detailed companion for experienced students of the potion-making arts.',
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
            <p class="eyebrow"><span class="sparkle">✦</span> A little magic between the covers</p>
            <h1 id="page-heading">Stories and spells<br>for <em>curious</em> readers.</h1>
            <p class="hero-description">
                Browse beloved guides, magical histories, and enchanting tales from the wizarding world.
            </p>
            <a class="shop-link" href="#catalog">Browse the book shelves <span aria-hidden="true">↓</span></a>
        </div>
        <div class="hero-art" aria-hidden="true">
            <span class="orbit orbit-one"></span>
            <span class="orbit orbit-two"></span>
            <span class="hero-moon">☾</span>
            <span class="hero-star star-one">✦</span>
            <span class="hero-star star-two">✧</span>
            <span class="hero-star star-three">✦</span>
            <span class="hero-caption">open a book,<br>find a little magic</span>
        </div>
        <div class="hero-note">
            <span class="note-icon" aria-hidden="true">✧</span>
            <span>Good books,<br>grand adventures.</span>
        </div>
    </section>

    <section class="catalog-section" id="catalog" aria-labelledby="catalog-heading">
        <div class="section-top">
            <div>
                <p class="eyebrow section-eyebrow">The bookshop catalogue</p>
                <h2 id="catalog-heading">Books for the magically minded</h2>
                <p class="section-intro">Spellbooks, histories, and tales for every curious reader.</p>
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
        <p>Turn the page. Let the magic begin.</p>
        <span aria-hidden="true">✦</span>
    </aside>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
