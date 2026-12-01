<?php
declare(strict_types=1);

function renderStorefrontHead(
    string $title,
    string $root = '../',
    bool $iconsFirst = true
): void
{
    $icons = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">';
    $stylesheet = '<link rel="stylesheet" href="' . $root . 'assets/css/style.css?v=storefront-37">';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <?= $iconsFirst ? "$icons\n$stylesheet" : "$stylesheet\n$icons" ?>
    <?php
}

function renderStorefrontHeader(string $page): void
{
    $isHome = $page === 'index';
    $isWishlist = $page === 'wishlist';
    $home = $isHome ? 'index.php' : '../index.php';
    $prefix = $isHome ? 'pages/' : '';
    $labelActions = in_array($page, ['about', 'checkout', 'wishlist'], true);
    $favoritesLabel = $isWishlist ? 'Lista de desejos' : 'Favoritos';
    $heartStyle = $isWishlist ? 'fa-solid' : 'fa-regular';
    ?>
    <header class="header">
        <div class="container">
            <a href="<?= $home ?>" class="logo" data-site-edit="<?= $page ?>-1"><span data-site-edit="<?= $page ?>-2">SØLID</span></a>
            <nav class="menu">
                <a href="<?= $home ?>" data-site-edit="<?= $page ?>-3">Home</a>
                <a href="<?= $prefix ?>shop.php" data-site-edit="<?= $page ?>-4">Shop</a>
                <a href="<?= $prefix ?>collections.php" data-site-edit="<?= $page ?>-5">Coleções</a>
                <a href="<?= $prefix ?>about.php" data-site-edit="<?= $page ?>-6">Sobre</a>
                <a href="<?= $prefix ?>contact.php" data-site-edit="<?= $page ?>-7">Contato</a>
            </nav>
            <div class="actions">
                <a href="<?= $prefix ?>wishlist.php"<?= $labelActions ? ' aria-label="' . $favoritesLabel . '"' : '' ?>><i class="<?= $heartStyle ?> fa-heart"></i></a>
                <a href="<?= $prefix ?>cart.php"<?= $labelActions ? ' aria-label="Carrinho"' : '' ?><?= $isHome ? ' data-site-edit="index-33"' : '' ?>><i class="fa-solid fa-bag-shopping"></i></a>
                <a href="<?= $prefix ?>login.php"<?= $labelActions || $isHome ? ' aria-label="Entrar"' : '' ?><?= $isHome ? ' data-account-link data-site-edit="index-35"' : '' ?>><i class="fa-regular fa-user"></i></a>
            </div>
        </div>
    </header>
    <?php
}

function renderStorefrontCatalogScripts(string $root = '../'): void
{
    require_once __DIR__ . '/catalog.php';

    $levels = $root === '' ? 1 : 2;
    renderStorefrontCatalog(dirname($_SERVER['SCRIPT_NAME'], $levels));
    ?>
    <script src="<?= $root ?>assets/js/products.js?v=storefront-shared-1"></script>
    <?php
}

function renderStorefrontScripts(string $root = '../'): void
{
    ?>
    <script src="<?= $root ?>assets/js/main.js?v=storefront-36"></script>
    <script src="<?= $root ?>assets/js/footer.js"></script>
    <script src="<?= $root ?>api/site-content.php"></script>
    <?php
}
