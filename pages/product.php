<?php require_once __DIR__ . '/../lib/storefront-layout.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php renderStorefrontHead('Produto | SØLID', iconsFirst: false); ?>
</head>

<body>

    <!-- HEADER -->

    <?php renderStorefrontHeader('product'); ?>

    <!-- PRODUTO -->

    <main>

        <section class="product-page">

            <div class="container">

                <div id="product-container">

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

    <?php renderStorefrontCatalogScripts(); ?>

    <script src="../assets/js/product.js?v=storefront-shared-1"></script>
    <script src="../assets/js/product-experience.js?v=gallery-images-1"></script>
    <?php renderStorefrontScripts(); ?></body>

</html>
