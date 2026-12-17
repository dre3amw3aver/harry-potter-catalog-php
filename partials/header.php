<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#171d1b">
    <meta name="description" content="A cozy wizarding bookshop catalogue of spellbooks, histories, and magical tales.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="./" aria-label="Wizarding Supply Co. home">
            <span class="brand-mark" aria-hidden="true">✦</span>
            <span>WIZARDING<br><strong>BOOKSHOP</strong></span>
        </a>
        <span class="header-note">A curious little bookshop</span>
        <a class="header-link" href="#catalog">Browse the shelves <span aria-hidden="true">↗</span></a>
    </header>
