<?php require_once __DIR__ . '/lib/storefront-layout.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
<?php renderStorefrontHead('SØLID | Premium Streetwear'); ?>
</head>

<body>

    <!-- ================= HEADER ================= -->

    <?php renderStorefrontHeader('index'); ?>

    <!-- ================= HERO ================= -->

    <main>
<section class="hero">

        <div class="container hero-container">

            <div class="hero-left">

                <span class="subtitle" data-site-edit="index-11">

                NEW COLLECTION 2026

            </span>

                <h1 data-site-edit="index-12">

                    WE DON'T<br> FOLLOW

                    <br> TRENDS.

                </h1>

                <p data-site-edit="index-13">

                    Minimalismo. Qualidade. Streetwear desenvolvido para quem cria seu próprio caminho.

                </p>

                <div class="hero-buttons">

                    <a href="<?= storefrontPageUrl('shop') ?>" class="btn-primary" data-site-edit="index-14">

                    Comprar Agora

                </a>

                    <a href="<?= storefrontPageUrl('about') ?>" class="btn-secondary" data-site-edit="index-15">

                    Nossa História

                </a>

                </div>

            </div>

            <div class="hero-right">

                <img src="<?= storefrontUrl('assets/images/products/M1.jpeg') ?>" alt="Moletom" data-site-edit="index-16">

            </div>

        </div>

    </section>

    <!-- ================= PRODUTOS ================= -->

    <section class="featured-products">

        <div class="section-title">

            <span data-site-edit="index-17">DESTAQUES</span>

            <h2 data-site-edit="index-18">Produtos em Destaque</h2>

        </div>

        <div id="products" class="products-grid" data-featured-only></div>

    </section>



    <!-- ================= SOBRE ================= -->

    <section class="history">

        <div class="history-content">

            <span data-site-edit="index-19">NOSSA HISTÓRIA</span>

            <h2 data-site-edit="index-20">

                Ser SØLID é permanecer firme.

            </h2>

            <p data-site-edit="index-21">

                Acreditamos que vestir-se é uma forma de comunicar quem você é. Criamos peças minimalistas, premium e atemporais para pessoas que valorizam identidade acima de tendências.

            </p>

            <a href="<?= storefrontPageUrl('about') ?>" class="btn-primary" data-site-edit="index-22">

                Conheça nossa história

            </a>

        </div>

    </section>



    <!-- ================= NEWSLETTER ================= -->

    <section class="newsletter">

        <div class="newsletter-content">

            <span data-site-edit="index-23">NOVIDADES</span>

            <h2 data-site-edit="index-24">

                Receba nossos lançamentos.

            </h2>

            <p data-site-edit="index-25">

                Seja o primeiro a conhecer novas coleções e promoções.

            </p>

            <form>

                <input type="email" placeholder="Digite seu e-mail" aria-label="Seu e-mail" required>

                <button>

                    Inscrever-se

                </button>

            </form>

        </div>

    </section>
</main>



    <!-- ================= FOOTER ================= -->

    <footer class="footer">

        <div class="footer-content">

            <div>

                <h3 data-site-edit="index-26">SØLID</h3>

                <p data-site-edit="index-27">

                    Premium Streetwear.

                </p>

            </div>              
            <div>
                
                <h4 data-site-edit="index-28">Institucional</h4>                <a href="<?= storefrontPageUrl('about') ?>" data-site-edit="index-29">Sobre</a>
                <a href="<?= storefrontPageUrl('contact') ?>" data-site-edit="index-30">Contato</a>            </div>
                



            <div>
                
                <h4 data-site-edit="index-31">Loja</h4>
                <a href="<?= storefrontPageUrl('shop') ?>" data-site-edit="index-32">Produtos</a>
                <a href="<?= storefrontPageUrl('cart') ?>">Carrinho</a>
            </div>



            <div>

                <h4 data-site-edit="index-34">Conta</h4>

                <a href="<?= storefrontPageUrl('login') ?>">Entrar</a>

                <a href="<?= storefrontPageUrl('register') ?>" data-site-edit="index-36">Cadastrar</a>

            </div>

        </div>

        <div class="copyright">

            © 2026 SØLID. Todos os direitos reservados.

        </div>

    </footer>



    <?php renderStorefrontCatalogScripts(); ?>
    <script src="<?= storefrontUrl('assets/js/shop.js?v=public-routes-1') ?>"></script>
    <script src="<?= storefrontUrl('assets/js/newsletter.js?v=public-routes-1') ?>"></script>
<?php renderStorefrontScripts(); ?></body>

</html>
