<?php
require_once __DIR__ . '/../lib/storefront-layout.php';
require_once __DIR__ . '/../lib/orders.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php renderStorefrontHead('Finalizar compra | SØLID'); ?>
</head>
<body>
    <?php renderStorefrontHeader('checkout'); ?>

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
                        <label>Nome completo<input id="customer-name" type="text" required autocomplete="name" maxlength="<?= SITE_ORDER_FIELD_LIMIT ?>"></label>
                        <label>WhatsApp<input id="customer-phone" type="tel" required autocomplete="tel" inputmode="numeric" maxlength="15" placeholder="(00) 00000-0000"></label>
                        <label>E-mail<input id="customer-email" type="email" required autocomplete="email" maxlength="<?= SITE_ORDER_FIELD_LIMIT ?>" placeholder="nome@exemplo.com"></label>
                        <label>CPF <small>(opcional)</small><input id="customer-cpf" type="text" inputmode="numeric" maxlength="14" placeholder="000.000.000-00"></label>
                        <label>CEP<input id="customer-zip" type="text" required inputmode="numeric" maxlength="9" placeholder="00000-000"></label>
                        
                        <label class="form-full">Cidade / UF<input id="customer-city" type="text" required maxlength="<?= SITE_ORDER_FIELD_LIMIT ?>" placeholder="Ex.: Belo Horizonte / MG"></label>
                        <label>Bairro<input id="customer-neighborhood" type="text" required maxlength="<?= SITE_ORDER_FIELD_LIMIT ?>"></label>
                        <label class="form-full">Rua / Avenida<input id="customer-address" type="text" required autocomplete="street-address" maxlength="<?= SITE_ORDER_FIELD_LIMIT ?>"></label>
                        <label>Número<input id="customer-number" type="text" required inputmode="numeric" maxlength="50" placeholder="Ex.: 123"></label>
                        <label>Complemento <small>(opcional)</small><input id="customer-complement" type="text" maxlength="<?= SITE_ORDER_FIELD_LIMIT ?>"></label>
                       
                        
                        <label>Recebimento<select id="delivery-method" required><option value="">Selecione</option><option>Entrega no endereço</option><option>Retirada a combinar</option></select></label>
                        <label>Forma de pagamento<select id="payment-method" required><option value="">Selecione</option><option>PIX</option><option>Cartão de crédito</option><option>Cartão de débito</option><option>Dinheiro</option></select></label>
                    </div>
                    <label>Detalhes do pagamento <small>(opcional)</small><input id="payment-details" type="text" maxlength="<?= SITE_ORDER_FIELD_LIMIT ?>" placeholder="Ex.: cartão em 2x ou troco para R$ 100,00"></label>
                    <label><span id="checkout-notes-label">Observações do pedido</span> <small>(opcional)</small>
                        <textarea id="customer-notes" rows="4" maxlength="<?= SITE_ORDER_NOTES_LIMIT ?>" aria-labelledby="checkout-notes-label" aria-describedby="checkout-notes-count" placeholder="Ponto de referência, melhor horário para entrega ou outra informação."></textarea>
                        <small id="checkout-notes-count">0 / <?= SITE_ORDER_NOTES_LIMIT ?> caracteres</small>
                    </label>
                    <p id="checkout-message" class="checkout-message" role="alert"></p>
                    <button class="btn-primary checkout-submit" type="submit"><i class="fa-brands fa-whatsapp"></i> Confirmar e enviar pedido pelo WhatsApp</button>
                    <section id="checkout-confirmation" class="checkout-confirmation" tabindex="-1" aria-labelledby="checkout-confirmation-title" hidden>
                        <h2 id="checkout-confirmation-title">Pedido registrado</h2>
                        <p></p>
                        <a class="btn-primary" target="_blank" rel="noopener">Abrir WhatsApp</a>
                    </section>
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
    <?php renderStorefrontCatalogScripts(); ?>
<script src="<?= storefrontUrl('assets/js/purchase-auth.js?v=public-routes-1') ?>"></script>
<script src="<?= storefrontUrl('assets/js/form-format.js?v=storefront-shared-1') ?>"></script><script src="<?= storefrontUrl('assets/js/checkout.js?v=checkout-field-limits-1') ?>"></script>
    <script src="<?= storefrontUrl('assets/js/address-lookup.js?v=delivery-address-12') ?>"></script><?php renderStorefrontScripts(); ?></body>
</html>
