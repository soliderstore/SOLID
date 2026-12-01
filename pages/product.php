<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produto | SØLID</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css?v=gallery-images-1">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <!-- HEADER -->

    <header class="header">

        <div class="container">

            <a href="../index.php" class="logo" data-site-edit="product-1">
                <span data-site-edit="product-2">SØLID</span>
            </a>

            <nav class="menu">

                <a href="../index.php" data-site-edit="product-3">Home</a>

                <a href="shop.php" data-site-edit="product-4">Shop</a>

                <a href="collections.php" data-site-edit="product-5">Coleções</a>

                <a href="about.php" data-site-edit="product-6">Sobre</a>

                <a href="contact.php" data-site-edit="product-7">Contato</a>

            </nav>

            <div class="actions">

                <a href="wishlist.php">

                    <i class="fa-regular fa-heart"></i>

                </a>

                <a href="cart.php">

                    <i class="fa-solid fa-bag-shopping"></i>

                </a>

                <a href="login.php">

                    <i class="fa-regular fa-user"></i>

                </a>

            </div>

        </div>

    </header>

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

    <?php require_once __DIR__ . '/../lib/catalog.php'; renderStorefrontCatalog(dirname($_SERVER['SCRIPT_NAME'], 2)); ?><script src="../assets/js/products.js?v=catalog-inline-1"></script>

    <script src="../assets/js/product.js?v=gallery-images-2"></script>
    <script src="../assets/js/product-experience.js?v=gallery-images-1"></script>
    <script src="../assets/js/main.js?v=storefront-36"></script>
    <script src="../assets/js/footer.js"></script>

<script src="../api/site-content.php"></script></body>

</html>
