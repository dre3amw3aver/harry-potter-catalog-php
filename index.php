<?php
$pageTitle = 'Harry Potter Books for Sale';

$products = [
    ['name' => "Harry Potter and the Sorcerer's Stone", 'cover' => 'assets/covers/book-1.svg', 'price' => 550, 'stock' => 12],
    ['name' => 'Harry Potter and the Chamber of Secrets', 'cover' => 'assets/covers/book-2.svg', 'price' => 575, 'stock' => 8],
    ['name' => 'Harry Potter and the Prisoner of Azkaban', 'cover' => 'assets/covers/book-3.svg', 'price' => 600, 'stock' => 5],
    ['name' => 'Harry Potter and the Goblet of Fire', 'cover' => 'assets/covers/book-4.svg', 'price' => 650, 'stock' => 9],
    ['name' => 'Harry Potter and the Order of the Phoenix', 'cover' => 'assets/covers/book-5.svg', 'price' => 700, 'stock' => 0],
    ['name' => 'Harry Potter and the Half-Blood Prince', 'cover' => 'assets/covers/book-6.svg', 'price' => 675, 'stock' => 6],
    ['name' => 'Harry Potter and the Deathly Hallows', 'cover' => 'assets/covers/book-7.svg', 'price' => 725, 'stock' => 11],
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
    <section class="shop-intro">
        <h1>Harry Potter Books for Sale</h1>
        <p>Shop all seven books in the Harry Potter series.</p>
    </section>

    <section class="catalog" id="catalog" aria-labelledby="catalog-heading">
        <div class="catalog-heading">
            <h2 id="catalog-heading">The Complete Series</h2>
            <p><?= number_format($catalogSummary['units']) ?> books available · <?= formatPrice($catalogSummary['value']) ?> inventory value</p>
        </div>

        <div class="book-grid">
            <?php foreach ($products as $index => $product): ?>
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

                <article class="book-card">
                    <img
                        class="book-image"
                        src="<?= htmlspecialchars($product['cover'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="Original illustrated cover for book <?= $index + 1 ?>"
                    >
                    <div class="book-details">
                        <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <span class="stock-badge <?= $stockClass ?>"><?= $availability ?></span>
                        <div class="book-footer">
                            <strong class="price"><?= formatPrice($product['price']) ?></strong>
                            <span class="stock-count"><?= number_format($product['stock']) ?> left</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
