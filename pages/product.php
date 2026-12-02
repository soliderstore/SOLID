<?php
require_once __DIR__ . '/../lib/storefront-layout.php';
require_once __DIR__ . '/../lib/catalog.php';

$requestPath = storefrontRequestPath();
preg_match('~/p/([a-f0-9]{16})/?$~iD', $requestPath, $match);
$publicCode = isset($match[1]) ? strtoupper($match[1]) : null;
$legacyId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$products = storefrontCatalog(storefrontRoot());
$product = null;
foreach ($products ?? [] as $candidate) {
    $matchesProduct = $publicCode === null
        ? $candidate['id'] === $legacyId
        : basename($candidate['url']) === $publicCode;
    if ($matchesProduct) {
        $product = $candidate;
        break;
    }
}

if ($product && ($requestPath !== $product['url'] || isset($_GET['id']))) {
    $parameters = $_GET;
    unset($parameters['id']);
    storefrontRedirect($product['url'], http_build_query($parameters, '', '&', PHP_QUERY_RFC3986));
}

if (!$product) {
    http_response_code($products === null ? 503 : 404);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php renderStorefrontHead(($product['name'] ?? 'Produto') . ' | SØLID', iconsFirst: false); ?>
</head>

<body>

    <!-- HEADER -->

    <?php renderStorefrontHeader('product'); ?>

    <!-- PRODUTO -->

    <main>

        <section class="product-page">

            <div class="container">

                <div id="product-container"<?= $product ? ' data-product-id="' . $product['id'] . '"' : '' ?>>
                    <?php if (!$product): ?>
                        <h1><?= $products === null ? 'Não foi possível carregar o produto.' : 'Produto não encontrado.' ?></h1>
                    <?php endif; ?>
                </div>

            </div>

        </section>

    </main>

    <!-- FOOTER -->

    <footer class="footer">

        <div class="copyright">

            © 2026 SØLID.

        </div>

    </footer>

    <?php if ($product): ?>
        <?php renderStorefrontCatalogScripts(products: $products); ?>
        <script src="<?= storefrontUrl('assets/js/product.js?v=public-routes-1') ?>"></script>
        <script src="<?= storefrontUrl('assets/js/product-experience.js?v=public-routes-1') ?>"></script>
    <?php endif; ?>
    <?php renderStorefrontScripts(); ?></body>

</html>
