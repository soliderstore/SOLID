<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <!-- Configurações -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SØLID | Premium Streetwear</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=storefront-34">

</head>

<body>

    <!-- ================= HEADER ================= -->

    <header class="header">

        <div class="container">

            <a href="index.php" class="logo" data-site-edit="index-1">

                <span data-site-edit="index-2">SØLID</span>

            </a>

            <nav class="menu">

                <a href="index.php" data-site-edit="index-3">Home</a>

                <a href="pages/shop.php" data-site-edit="index-4">Shop</a>

                <a href="pages/collections.php" data-site-edit="index-5">Coleções</a>

                <a href="pages/about.php" data-site-edit="index-6">Sobre</a>

                <a href="pages/contact.php" data-site-edit="index-7">Contato</a>

            </nav>

            <div class="actions">

                <a href="pages/wishlist.php">

                    <i class="fa-regular fa-heart"></i>

                </a>

                <a href="pages/cart.php" data-site-edit="index-33">

                    <i class="fa-solid fa-bag-shopping"></i>

                </a>

                <a href="pages/login.php" aria-label="Entrar" data-account-link data-site-edit="index-35">

                    <i class="fa-regular fa-user"></i>

                </a>

            </div>

        </div>

    </header>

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

                    <a href="pages/shop.php" class="btn-primary" data-site-edit="index-14">

                    Comprar Agora

                </a>

                    <a href="pages/about.php" class="btn-secondary" data-site-edit="index-15">

                    Nossa História

                </a>

                </div>

            </div>

            <div class="hero-right">

                <img src="assets/images/products/M1.jpeg" alt="Moletom" data-site-edit="index-16">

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

            <a href="pages/about.php" class="btn-primary" data-site-edit="index-22">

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
                
                <h4 data-site-edit="index-28">Institucional</h4>                <a href="pages/about.php" data-site-edit="index-29">Sobre</a>
                <a href="pages/contact.php" data-site-edit="index-30">Contato</a>            </div>
                



            <div>
                
                <h4 data-site-edit="index-31">Loja</h4>
                <a href="pages/shop.php" data-site-edit="index-32">Produtos</a>
                <a href="pages/cart.php">Carrinho</a>
            </div>



            <div>

                <h4 data-site-edit="index-34">Conta</h4>

                <a href="pages/login.php">Entrar</a>

                <a href="pages/register.php" data-site-edit="index-36">Cadastrar</a>

            </div>

        </div>

        <div class="copyright">

            © 2026 SØLID. Todos os direitos reservados.

        </div>

    </footer>



    <?php require_once __DIR__ . '/lib/catalog.php'; renderStorefrontCatalog(dirname($_SERVER['SCRIPT_NAME'])); ?><script src="assets/js/products.js?v=catalog-inline-1"></script>
    <script src="assets/js/shop.js?v=catalog-images-3"></script>
    <script src="assets/js/newsletter.js"></script>
<script src="assets/js/main.js?v=storefront-36"></script>
    <script src="assets/js/footer.js"></script>

<script src="api/site-content.php"></script></body>

</html>
