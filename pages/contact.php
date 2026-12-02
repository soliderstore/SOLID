<?php require_once __DIR__ . '/../lib/storefront-layout.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php renderStorefrontHead('Contato | SØLID'); ?>
</head>
<body>
    <main class="contact-page">
        <div class="container">
            <div class="section-title">
                <span data-site-edit="contact-1">FALE CONOSCO</span>
                <h1 data-site-edit="contact-2">Como podemos ajudar?</h1>
                <p data-site-edit="contact-3">Envie sua dúvida e nossa equipe responderá pelo WhatsApp.</p>
            </div>

            <div class="contact-layout">
                <div class="contact-intro">
                    <i class="fa-brands fa-whatsapp"></i>
                    <h2 data-site-edit="contact-4">Atendimento rápido</h2>
                    <p data-site-edit="contact-5">Conte o que você precisa. Sua mensagem será encaminhada diretamente para o atendimento da SØLID.</p>
                    <a href="https://wa.me/5531998244421" target="_blank" rel="noopener" data-site-edit="contact-6">+55 31 99824-4421</a>
                </div>

                <form id="contact-form" class="contact-form">
                    <label>Seu nome<input id="contact-name" maxlength="30" type="text" required autocomplete="name" placeholder="Seu nome (até 30 caracteres)"></label>
                    <label>Seu WhatsApp<input id="contact-phone" type="tel" required autocomplete="tel" inputmode="numeric" maxlength="15" placeholder="(00) 00000-0000"></label>
                    <label>Assunto<select id="contact-subject" required><option value="">Selecione o assunto</option><option>Produtos e tamanhos</option><option>Pedido em andamento</option><option>Entrega e frete</option><option>Troca ou devolução</option><option>Pagamento</option><option>Outro assunto</option></select></label>
                    <label>Sua dúvida<textarea id="contact-message" maxlength="150" rows="4" required placeholder="Como podemos ajudar? (até 150 caracteres)"></textarea></label>
                    <button class="btn-primary" type="submit"><i class="fa-brands fa-whatsapp"></i> Enviar dúvida pelo WhatsApp</button>
                </form>
            </div>
        </div>
    </main>

    <script src="<?= storefrontUrl('assets/js/form-format.js?v=storefront-shared-1') ?>"></script><script src="<?= storefrontUrl('assets/js/contact.js?v=storefront-shared-1') ?>"></script>
    <?php renderStorefrontScripts(); ?></body>
</html>
