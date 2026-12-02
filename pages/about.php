<?php require_once __DIR__ . '/../lib/storefront-layout.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php renderStorefrontHead('Sobre | SØLID'); ?>
</head>
<body>
    <?php renderStorefrontHeader('about'); ?>
    <main>
        <section class="about-hero"><div class="container"><span data-site-edit="about-11">SOBRE A SØLID</span><h1 data-site-edit="about-12">Mais do que roupas.<br>Construímos identidade.</h1></div></section>
        <section class="about-story"><div class="container">
            <span class="about-eyebrow" data-site-edit="about-13">NOSSA HISTÓRIA</span>
            <h2 data-site-edit="about-14">Uma marca criada com propósito.</h2>
            <p data-site-edit="about-15">A SØLID nasceu da vontade de criar um streetwear que fosse além da aparência. A ideia era vestir pessoas que desejam expressar quem são, permanecendo firmes em seus valores mesmo em meio a um mundo que muda o tempo todo.</p>
            <p data-site-edit="about-16">Inspirada pela fé e pela força de uma identidade verdadeira, a marca une design minimalista, qualidade e mensagens que apontam para aquilo que permanece. Cada peça é pensada para acompanhar a rotina, gerar conversas e lembrar que estilo também pode carregar propósito.</p>
            <p data-site-edit="about-17">Não buscamos seguir todas as tendências. Queremos criar roupas com significado para quem escolhe caminhar com autenticidade, coragem e convicção.</p>
        </div></section>
        <section class="about-mission"><div class="container">
            <span class="about-eyebrow" data-site-edit="about-18">NOSSA MISSÃO</span>
            <h2 data-site-edit="about-19">Espalhar uma mensagem que permanece.</h2>
            <p data-site-edit="about-20">A SØLID existe para levar a Palavra e seus valores para além de quatro paredes, usando a moda como uma forma criativa de comunicação. Acreditamos que uma roupa pode ser um lembrete de fé, uma declaração de esperança e uma oportunidade de inspirar alguém.</p>
            <p data-site-edit="about-21">Nosso intuito é criar uma comunidade que vista propósito: pessoas que escolhem viver sua fé com naturalidade, excelência e identidade própria.</p>
        </div></section>
        <section class="about-verse"><div class="container">
            <span class="about-eyebrow" data-site-edit="about-22">NOSSA INSPIRAÇÃO</span>
            <blockquote data-site-edit="about-23">“Seja forte e corajoso... pois o Senhor, seu Deus, estará com você.”</blockquote>
            <cite>Josué 1:9</cite>
            <p data-site-edit="about-24">É essa firmeza que inspira o nome SØLID e cada escolha que fazemos.</p>
        </div></section>
        <section class="about-values"><div class="container">
            <div class="value"><h3 data-site-edit="about-25">Fé</h3><p data-site-edit="about-26">Uma mensagem de esperança e firmeza presente em cada detalhe.</p></div>
            <div class="value"><h3 data-site-edit="about-27">Qualidade</h3><p data-site-edit="about-28">Peças desenvolvidas para durar, acompanhar e representar você.</p></div>
            <div class="value"><h3 data-site-edit="about-29">Identidade</h3><p data-site-edit="about-30">Menos excesso, mais propósito para quem não vive apenas de tendências.</p></div>
        </div></section>
        <section class="about-cta"><div class="container"><h2 data-site-edit="about-31">Faça parte da SØLID.</h2><a href="<?= storefrontPageUrl('shop') ?>" class="btn-primary" data-site-edit="about-32">Conheça a coleção</a></div></section>
    </main>
    <footer class="footer"></footer>
    <?php renderStorefrontScripts(); ?></body>
</html>
