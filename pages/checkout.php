<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar compra | SØLID</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=storefront-34">
</head>
<body>
    <header class="header">
        <div class="container">
            <a href="../index.php" class="logo" data-site-edit="checkout-1"><span data-site-edit="checkout-2">SØLID</span></a>
            <nav class="menu">
                <a href="../index.php" data-site-edit="checkout-3">Home</a>
                <a href="shop.php" data-site-edit="checkout-4">Shop</a>
                <a href="collections.php" data-site-edit="checkout-5">Coleções</a>
                <a href="about.php" data-site-edit="checkout-6">Sobre</a>
                <a href="contact.php" data-site-edit="checkout-7">Contato</a>
            </nav>
            <div class="actions">
                <a href="wishlist.php" aria-label="Favoritos"><i class="fa-regular fa-heart"></i></a>
                <a href="cart.php" aria-label="Carrinho"><i class="fa-solid fa-bag-shopping"></i></a>
                <a href="login.php" aria-label="Entrar"><i class="fa-regular fa-user"></i></a>
            </div>
        </div>
    </header>

    <main class="checkout-page">
        <div class="container">
            <div class="section-title">
                <span data-site-edit="checkout-11">CHECKOUT</span>
                <h1 data-site-edit="checkout-12">Finalizar Compra</h1>
                <p data-site-edit="checkout-13">Preencha seus dados para enviar o pedido.</p>
            </div>

            <div id="checkout-content" class="checkout-layout">
                <form id="checkout-form" class="checkout-form">
                    <h2 data-site-edit="checkout-14">Seus dados</h2>
                    <div class="form-grid">
                        <label>Nome completo<input id="customer-name" type="text" required autocomplete="name"></label>
                        <label>WhatsApp<input id="customer-phone" type="tel" required autocomplete="tel" inputmode="numeric" maxlength="15" placeholder="(00) 00000-0000"></label>
                        <label>E-mail<input id="customer-email" type="email" required autocomplete="email" placeholder="nome@exemplo.com"></label>
                        <label>CPF <small>(opcional)</small><input id="customer-cpf" type="text" inputmode="numeric" maxlength="14" placeholder="000.000.000-00"></label>
                        <label>CEP<input id="customer-zip" type="text" required inputmode="numeric" maxlength="9" placeholder="00000-000"></label>
                        
                        <label class="form-full">Cidade / UF<input id="customer-city" type="text" required placeholder="Ex.: Belo Horizonte / MG"></label>
                        <label>Bairro<input id="customer-neighborhood" type="text" required></label>
                        <label class="form-full">Rua / Avenida<input id="customer-address" type="text" required autocomplete="street-address"></label>
                        <label>Número<input id="customer-number" type="text" required inputmode="numeric" maxlength="8" placeholder="Ex.: 123"></label>
                        <label>Complemento <small>(opcional)</small><input id="customer-complement" type="text"></label>
                       
                        
                        <label>Recebimento<select id="delivery-method" required><option value="">Selecione</option><option>Entrega no endereço</option><option>Retirada a combinar</option></select></label>
                        <label>Forma de pagamento<select id="payment-method" required><option value="">Selecione</option><option>PIX</option><option>Cartão de crédito</option><option>Cartão de débito</option><option>Dinheiro</option></select></label>
                    </div>
                    <label>Detalhes do pagamento <small>(opcional)</small><input id="payment-details" type="text" placeholder="Ex.: cartão em 2x ou troco para R$ 100,00"></label>
                    <label>Observações do pedido <small>(opcional)</small><textarea id="customer-notes" rows="4" placeholder="Ponto de referência, melhor horário para entrega ou outra informação."></textarea></label>
                    <p id="checkout-message" class="checkout-message" role="alert"></p>
                    <button class="btn-primary checkout-submit" type="submit"><i class="fa-brands fa-whatsapp"></i> Confirmar e enviar pedido pelo WhatsApp</button>
                </form>

                <aside class="checkout-summary">
                    <h2>Resumo do pedido</h2>
                    <div id="checkout-items"></div>
                    <div id="checkout-coupon" class="checkout-coupon"></div>
                    <div class="checkout-total"><span data-site-edit="checkout-15">Total</span><strong id="checkout-total"></strong></div>
                </aside>
            </div>
        </div>
    </main>

    <footer class="footer"><div class="copyright">© 2026 SØLID. Todos os direitos reservados.</div></footer>
    <?php require_once __DIR__ . '/../lib/catalog.php'; renderStorefrontCatalog(dirname($_SERVER['SCRIPT_NAME'], 2)); ?><script src="../assets/js/products.js?v=catalog-inline-1"></script>
<script src="../assets/js/purchase-auth.js?v=delivery-address-12"></script>
<script src="../assets/js/checkout.js?v=orders-28"></script>
    <script src="../assets/js/address-lookup.js?v=delivery-address-12"></script><script src="../assets/js/main.js?v=storefront-36"></script>
    <script src="../assets/js/footer.js"></script>
<script src="../api/site-content.php"></script></body>
</html>
