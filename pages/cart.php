<?php require_once __DIR__ . '/../lib/storefront-layout.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php renderStorefrontHead('Carrinho | SØLID'); ?>
</head>
<body class="cart-screen">
<main><section class="cart-page"><div class="container">
<div class="cart-page-heading"><div><span data-site-edit="cart-1">SEU CARRINHO</span><h1>Pronto para ser seu.</h1></div><a href="<?= storefrontPageUrl('shop') ?>">Continuar comprando <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
<a href="<?= storefrontPageUrl('profile') ?>" class="cart-delivery"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span id="cart-delivery-label">Escolha o endereço de entrega ao continuar</span><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
<div class="cart-content">
<div class="cart-products" aria-label="Produtos do carrinho"></div>
<aside class="cart-summary"><div class="summary-card">
<h3 data-site-edit="cart-12">Resumo do pedido</h3>
<div class="summary-row"><span data-site-edit="cart-13">Produtos selecionados</span><strong id="subtotal">R$ 0,00</strong></div>
<div class="coupon-box"><div class="coupon-heading"><i class="fa-solid fa-ticket" aria-hidden="true"></i><label for="coupon-code">Inserir código do cupom</label></div>
<div class="coupon-form"><input id="coupon-code" type="text" placeholder="Digite seu cupom" autocomplete="off"><button id="apply-coupon" type="button">Aplicar</button></div>
<small id="coupon-message" role="status">Use SOLID10 na primeira compra e ganhe 10% de desconto.</small></div>
<div class="summary-row"><span data-site-edit="cart-14">Frete</span><strong>A combinar</strong></div>
<div class="summary-row"><span data-site-edit="cart-15">Desconto</span><strong id="discount">R$ 0,00</strong></div>
<div class="summary-total"><span data-site-edit="cart-16">Total dos produtos</span><strong id="total">R$ 0,00</strong></div>
<p class="cart-shipping-note">Entrega e pagamento são combinados com a SØLID pelo WhatsApp.</p>
</div></aside></div></div></section></main>
<div class="cart-checkout-bar" aria-label="Finalizar pedido"><div><small>Total dos produtos</small><strong id="cart-bar-total">R$ 0,00</strong><span id="cart-bar-savings"></span></div><a href="<?= storefrontPageUrl('checkout') ?>" class="btn-primary" id="cart-continue" data-checkout-link>Continuar (0)</a></div>
<?php renderStorefrontCatalogScripts(); ?><script src="<?= storefrontUrl('assets/js/purchase-auth.js?v=public-routes-1') ?>"></script><script src="<?= storefrontUrl('assets/js/cart.js?v=public-routes-1') ?>"></script><?php renderStorefrontScripts(); ?></body></html>