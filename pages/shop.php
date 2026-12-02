<?php
require_once __DIR__ . '/../lib/storefront-layout.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
<?php renderStorefrontHead('Shop | SØLID', iconsFirst: false); ?>
</head>

<body>

<?php renderStorefrontHeader('shop'); ?>

<main>

<section class="shop-hero">

    <div class="container">

        <span data-site-edit="shop-11">SHOP</span>

        <h1 data-site-edit="shop-12">

            Nossa Coleção

        </h1>

        <p data-site-edit="shop-13">

            Descubra peças desenvolvidas para quem busca
            autenticidade e qualidade.

        </p>

    </div>

</section>

<section class="shop-toolbar">

    <div class="container">

        <input
        type="text"
        placeholder="Pesquisar produtos...">

        <select>

            <option>Todas Categorias</option>

            <option>Moletom</option>

            <option>Camiseta</option>

            <option>Boné</option>

        </select>

        <select>

            <option>Ordenar</option>

            <option>Menor preço</option>

            <option>Maior preço</option>

            <option>Mais recentes</option>

        </select>

    </div>

</section>

<section class="shop-products">

    <div class="container">

        <div id="products" class="products-grid">

        </div>

    </div>

</section>

<section class="newsletter">

    <div class="newsletter-content">

        <span data-site-edit="shop-14">NOVIDADES</span>

        <h2 data-site-edit="shop-15">

            Receba nossos lançamentos.

        </h2>

        <p data-site-edit="shop-16">

            Seja o primeiro a conhecer novas coleções.

        </p>

        <form>

            <input
            type="email"
            placeholder="Digite seu e-mail"
            aria-label="Seu e-mail"
            required>

            <button>

                Inscrever-se

            </button>

        </form>

    </div>

</section>

</main>

<footer class="footer">

    <div class="copyright">

        © 2026 SØLID.

    </div>

</footer>

<?php renderStorefrontCatalogScripts(); ?>
<script src="<?= storefrontUrl('assets/js/shop.js?v=public-routes-1') ?>"></script>
<script src="<?= storefrontUrl('assets/js/newsletter.js?v=public-routes-1') ?>"></script>
<?php renderStorefrontScripts(); ?></body>

</html>
