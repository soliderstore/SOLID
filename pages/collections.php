<?php require_once __DIR__ . '/../lib/storefront-layout.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Street Cristã | SØLID</title>
    <?php renderStorefrontRouteConfig(); ?>

    <link rel="stylesheet" href="<?= storefrontUrl('assets/css/reset.css') ?>">
    <link rel="stylesheet" href="<?= storefrontUrl('assets/css/variables.css') ?>">
    <link rel="stylesheet" href="<?= storefrontUrl('assets/css/style.css?v=storefront-37') ?>">
    <link rel="stylesheet" href="<?= storefrontUrl('assets/css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= storefrontUrl('assets/css/pages/collections.css') ?>">

</head>

<body>

    <!-- NAVBAR -->
    <!-- Cole aqui a mesma navbar da Home -->



    <!-- ================= HERO ================= -->

    <main>
<section class="collections-hero">

        <div class="collections-container">

            <div class="collections-left">

                <span class="collections-subtitle" data-site-edit="collections-1">

                    SØLID®

                </span>

                <h1 data-site-edit="collections-2">

                    STREET<br>
                    CRISTÃ

                </h1>

                <p data-site-edit="collections-3">

                    Nossa primeira coleção foi criada para representar Cristo
                    através da moda. Um streetwear minimalista, premium e cheio
                    de propósito, desenvolvido para quem deseja expressar sua fé
                    também no seu estilo.

                </p>

                <div class="collections-buttons">

                    <a href="#collections" class="btn-primary" data-site-edit="collections-4">

                        Conhecer Coleção

                    </a>

                    <a href="<?= storefrontPageUrl('shop') ?>" class="btn-secondary" data-site-edit="collections-5">

                        Comprar

                    </a>

                </div>

            </div>

            <div class="collections-right">

                <img src="<?= storefrontUrl('assets/images/products/F1.jpeg') ?>"
                    alt="Street Cristã" data-site-edit="collections-6">

            </div>

        </div>

    </section>



    <!-- ================= COLLECTION ================= -->

    <section class="collections" id="collections">

        <div class="section-title">

            <span data-site-edit="collections-7">

                PRIMEIRA COLEÇÃO

            </span>

            <h2 data-site-edit="collections-8">

                Street Cristã

            </h2>

        </div>

        <div class="collections-grid">

            <div class="collection-card">

                <div class="collection-image">

                    <img src="<?= storefrontUrl('assets/images/products/F1.jpeg') ?>"
                        alt="Street Cristã" data-site-edit="collections-9">

                </div>

                <div class="collection-content">

                    <span data-site-edit="collections-10">

                        COLLECTION 01

                    </span>

                    <h3 data-site-edit="collections-11">

                        Street Cristã

                    </h3>

                    <p data-site-edit="collections-12">

                        A Street Cristã representa a essência da SØLID.
                        Uma coleção desenvolvida para unir moda, propósito e
                        qualidade. Cada peça foi criada para transmitir valores,
                        identidade e fé através de um design contemporâneo e
                        minimalista.

                    </p>

                    <div class="collection-footer">

                        <span class="collection-tag" data-site-edit="collections-13">

                            Premium Collection

                        </span>

                        <a href="<?= storefrontPageUrl('shop') ?>"
                            class="btn-primary" data-site-edit="collections-14">

                            Ver Produtos

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>
    <!-- ================= ABOUT COLLECTION ================= -->

<section class="featured-collection">

    <div class="featured-container">

        <div class="featured-image">

            <img src="<?= storefrontUrl('assets/images/products/F2.jpeg') ?>"
                alt="Street Cristã" data-site-edit="collections-15">

        </div>

        <div class="featured-content">

            <span data-site-edit="collections-16">

                SOBRE A COLEÇÃO

            </span>

            <h2 data-site-edit="collections-17">

                Vista sua fé.
                Viva seu propósito.

            </h2>

            <p data-site-edit="collections-18">

                A Street Cristã nasceu para mostrar que a moda pode transmitir
                princípios, identidade e propósito.

                Cada peça foi desenhada para unir conforto, qualidade e
                minimalismo, permitindo que qualquer pessoa carregue sua fé
                através do estilo.

                Mais do que uma coleção, este é o início da identidade da
                SØLID.

            </p>

            <div class="featured-info">

                <div class="featured-item">

                    <h3 data-site-edit="collections-19">01</h3>

                    <span data-site-edit="collections-20">

                        Coleção

                    </span>

                </div>

                <div class="featured-item">

                    <h3 data-site-edit="collections-21">100%</h3>

                    <span data-site-edit="collections-22">

                        Premium

                    </span>

                </div>

                <div class="featured-item">

                    <h3 data-site-edit="collections-23">∞</h3>

                    <span data-site-edit="collections-24">

                        Propósito

                    </span>

                </div>

            </div>

        </div>

    </div>

</section>





<!-- ================= NEXT DROP ================= -->

<section class="next-drop">

    <span data-site-edit="collections-25">

        EM BREVE

    </span>

    <h2 data-site-edit="collections-26">

        Novas Peças
        Estão Chegando

    </h2>

    <p data-site-edit="collections-27">

        A Street Cristã continuará crescendo.

        Em breve serão lançadas novas camisetas,
        moletons, acessórios e peças exclusivas,
        mantendo a essência da SØLID.

    </p>

    <a href="<?= storefrontPageUrl('shop') ?>"

        class="btn-primary" data-site-edit="collections-28">

        Comprar Agora

    </a>

</section>





<!-- ================= NEWSLETTER ================= -->

<section class="collections-newsletter">

    <div class="newsletter-content">

        <span data-site-edit="collections-29">

            FAÇA PARTE

        </span>

        <h2 data-site-edit="collections-30">

            Entre para a comunidade SØLID

        </h2>

        <p data-site-edit="collections-31">

            Receba novidades,
            descontos exclusivos e seja o primeiro
            a conhecer os próximos lançamentos.

        </p>

        <form>

            <input

                type="email"

                placeholder="Digite seu e-mail"
                aria-label="Seu e-mail"
                required>

            <button type="submit">

                Quero Participar

            </button>

        </form>

    </div>

</section>
</main>





<!-- FOOTER -->

<!-- Cole aqui exatamente o footer do index -->



<script src="<?= storefrontUrl('assets/js/collections.js') ?>"></script>
<script src="<?= storefrontUrl('assets/js/newsletter.js?v=public-routes-1') ?>"></script>
<?php renderStorefrontScripts(); ?></body>

</html>
