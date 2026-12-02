<?php require_once __DIR__ . '/../lib/storefront-layout.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php renderStorefrontHead('Lista de Desejos | SØLID'); ?>
</head>
<body>
    <?php renderStorefrontHeader('wishlist'); ?>
    <main class="wishlist-page">
        <section class="container">
            <div class="section-title">
                <span data-site-edit="wishlist-11">FAVORITOS</span>
                <h1 data-site-edit="wishlist-12">Lista de Desejos</h1>
                <p data-site-edit="wishlist-13">Os produtos que você salvou.</p>
            </div>
            <div id="wishlist-products" class="products-grid"></div>
        </section>
    </main>
    <footer class="footer"><div class="copyright">© 2026 SØLID. Todos os direitos reservados.</div></footer>
    <?php renderStorefrontCatalogScripts(); ?>
<script src="<?= storefrontUrl('assets/js/wishlist.js?v=public-routes-1') ?>"></script>
    <?php renderStorefrontScripts(); ?></body>
</html>
