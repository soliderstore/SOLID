<?php
declare(strict_types=1);

require_once __DIR__ . '/storefront-routes.php';

function renderStorefrontRouteConfig(): void
{
    static $rendered = false;
    if ($rendered) return;
    $rendered = true;
    $settings = ['root' => storefrontUrl(), 'pages' => array_map('storefrontUrl', STOREFRONT_PAGES)];
    echo '<script>const solidStorefront = ' . json_encode($settings, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) . ';</script>';
}

function renderStorefrontHead(
    string $title,
    ?string $root = null,
    bool $iconsFirst = true
): void
{
    $icons = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">';
    $stylesheet = '<link rel="stylesheet" href="' . ($root ?? storefrontUrl()) . 'assets/css/style.css?v=account-checkout-1">';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <?= $iconsFirst ? "$icons\n$stylesheet" : "$stylesheet\n$icons" ?>
    <?php renderStorefrontRouteConfig(); ?>
    <?php
}

function renderStorefrontHeader(string $page): void
{
    $isHome = $page === 'index';
    $isWishlist = $page === 'wishlist';
    $home = storefrontPageUrl('index');
    $labelActions = in_array($page, ['about', 'checkout', 'wishlist'], true);
    $favoritesLabel = $isWishlist ? 'Lista de desejos' : 'Favoritos';
    $heartStyle = $isWishlist ? 'fa-solid' : 'fa-regular';
    ?>
    <header class="header">
        <div class="container">
            <a href="<?= $home ?>" class="logo" data-site-edit="<?= $page ?>-1"><span data-site-edit="<?= $page ?>-2">SØLID</span></a>
            <nav class="menu">
                <a href="<?= $home ?>" data-site-edit="<?= $page ?>-3">Home</a>
                <a href="<?= storefrontPageUrl('shop') ?>" data-site-edit="<?= $page ?>-4">Shop</a>
                <a href="<?= storefrontPageUrl('collections') ?>" data-site-edit="<?= $page ?>-5">Coleções</a>
                <a href="<?= storefrontPageUrl('about') ?>" data-site-edit="<?= $page ?>-6">Sobre</a>
                <a href="<?= storefrontPageUrl('contact') ?>" data-site-edit="<?= $page ?>-7">Contato</a>
            </nav>
            <div class="actions">
                <a href="<?= storefrontPageUrl('wishlist') ?>"<?= $labelActions ? ' aria-label="' . $favoritesLabel . '"' : '' ?>><i class="<?= $heartStyle ?> fa-heart"></i></a>
                <a href="<?= storefrontPageUrl('cart') ?>"<?= $labelActions ? ' aria-label="Carrinho"' : '' ?><?= $isHome ? ' data-site-edit="index-33"' : '' ?>><i class="fa-solid fa-bag-shopping"></i></a>
                <a href="<?= storefrontPageUrl('login') ?>"<?= $labelActions || $isHome ? ' aria-label="Entrar"' : '' ?><?= $isHome ? ' data-account-link data-site-edit="index-35"' : '' ?>><i class="fa-regular fa-user"></i></a>
            </div>
        </div>
    </header>
    <?php
}

function renderStorefrontCatalogScripts(?string $root = null, ?string $siteRoot = null, ?array $products = null): void
{
    require_once __DIR__ . '/catalog.php';

    renderStorefrontCatalogProducts($products ?? storefrontCatalog($siteRoot ?? storefrontRoot()));
    ?>
    <script src="<?= $root ?? storefrontUrl() ?>assets/js/products.js?v=storefront-shared-1"></script>
    <?php
}

function renderStorefrontScripts(?string $root = null): void
{
    renderStorefrontRouteConfig();
    $root ??= storefrontUrl();
    ?>
    <script src="<?= $root ?>assets/js/main.js?v=public-routes-1"></script>
    <script src="<?= $root ?>assets/js/footer.js?v=public-routes-1"></script>
    <script src="<?= $root ?>api/site-content.php"></script>
    <?php
}
