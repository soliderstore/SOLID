<?php
declare(strict_types=1);
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
header('Cache-Control: no-store, private');header('X-Frame-Options: DENY');header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; img-src 'self' https: data:; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../lib/admin-access.php';
require_once __DIR__ . '/../lib/storefront-routes.php';

$loginUrl = storefrontPageUrl('login') . '?next=admin';
$userId = (int)($_SESSION['user_id'] ?? 0);
try {
    $admin = $userId === 0 ? null : findAdministrator(database(), $userId);
} catch (PDOException $error) {
    error_log('Admin database error: ' . $error->getMessage());
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    exit('O painel administrativo está indisponível. Tente novamente mais tarde.');
}
if (!$admin) {
    header('Location: ' . $loginUrl);
    exit;
}
if ($admin['must_change_password']) {
    header('Location: ../pages/admin.php?tab=security');
    exit;
}
session_write_close();
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#0A0A0A"><title>SØLID Admin</title><link rel="manifest" href="manifest.json" crossorigin="use-credentials"><link rel="apple-touch-icon" href="icon-192.png?v=pwa-logo-1"><link rel="stylesheet" href="admin.css?v=order-cards-1"><script src="admin.js?v=status-flow-2" data-login-url="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>" defer></script></head>
<body><aside><a class="brand" href="index.php">SØLID<span>ADMIN / GESTÃO DE PEDIDOS</span></a><nav aria-label="Navegação principal"><button data-view="dashboard">◈ Dashboard</button><button data-view="orders">▤ Pedidos</button><button data-view="new">＋ Novo Pedido</button><button data-view="settings">⚙ Configurações</button></nav><a href="../pages/admin.php?tab=products">Gerenciar loja ↗</a><a href="<?= htmlspecialchars(storefrontPageUrl('profile'), ENT_QUOTES, 'UTF-8') ?>">Minha conta ↗</a><a href="<?= htmlspecialchars(storefrontPageUrl('index'), ENT_QUOTES, 'UTF-8') ?>">Visitar SØLID ↗</a><small>Uma marca. Todos os pedidos.</small></aside>
<main><header><div><span class="eyebrow">SØLID / OPERAÇÃO</span><h1 id="title">Visão geral</h1></div><div class="header-actions"><button type="button" data-install-app>Instalar app</button><button data-view="new" class="primary">+ Novo Pedido</button></div></header><p id="connection" role="status">Carregando pedidos…</p><div id="alerts" role="status" aria-live="polite"></div>
<section id="dashboard"><div class="section-heading"><h2>Seu negócio em movimento.</h2><span>Site + WhatsApp</span></div><div id="metrics" class="metrics"></div></section>
<section id="order-section"><div class="section-heading"><h2>Central de pedidos</h2><button id="export">Exportar CSV</button></div><form id="filters" class="filters"><label>Pesquisar<input name="q" placeholder="Nome, pedido ou telefone" maxlength="150"></label><label>Status<select name="status" id="status-filter"><option value="">Todos</option></select></label><label>Origem<select name="origin"><option value="">Todos os canais</option><option value="site">Site</option><option value="whatsapp">WhatsApp</option></select></label><label>Desde<input type="date" name="from"></label><label>Até<input type="date" name="to"></label></form><p class="muted">Indicadores seguem os filtros. Lista limitada aos 500 pedidos mais recentes do filtro.</p><div id="orders" class="orders"></div></section>
<section id="manual" hidden><div class="section-heading"><h2 id="manual-title">Pedido do WhatsApp</h2><span>Canal / WhatsApp</span></div><form id="manual-form"><input type="hidden" name="id"><input type="hidden" name="revision"><h3>01 / Cliente e entrega</h3><div class="grid" id="customer-fields"></div><h3>02 / Produtos</h3><div id="items"></div><button type="button" id="add-item">+ Adicionar produto</button><div class="grid"><label>Desconto (R$)<input name="discount" type="number" min="0" max="9999999" step="0.01" value="0" required></label><label>Frete (R$)<input name="shipping" type="number" min="0" max="9999999" step="0.01" value="0" required></label><label>Status do pedido<select name="status" id="manual-status"></select></label><label>Pagamento<select name="payment_status" id="manual-payment"></select></label></div><label>Observações<textarea name="notes" maxlength="2000" rows="3"></textarea></label><p id="manual-total" class="total"></p><p class="muted">Valores e estoque são conferidos no servidor. Marque como pago apenas após conferir o recebimento.</p><button class="primary" type="submit">Salvar pedido</button></form></section>
<section id="settings" hidden>
<h2>Instalar SØLID Admin</h2>
<button id="install" type="button" data-install-app>Instalar aplicativo</button>
<div id="install-status" role="status"></div>
<h3>Notificações</h3><button id="notify">Autorizar alertas neste dispositivo</button><p>O painel consulta novos pedidos a cada 10 segundos enquanto está aberto. Alertas do sistema dependem da permissão e do suporte do navegador. Push em segundo plano requer um serviço de envio ainda não configurado.</p>
<h3>Segurança e administração</h3>
<ul><li><a href="../pages/admin.php?tab=products">Gerenciar produtos e fotos</a></li><li><a href="../pages/admin.php?tab=security">Alterar senha</a></li></ul>
<p>Pagamentos são conferidos manualmente. Não há aprovação automática por provedor de pagamentos.</p>
</section>
</main>
<dialog id="install-help" aria-labelledby="install-help-title">
<h2 id="install-help-title">Instalar SØLID Admin</h2>
<p id="install-https" hidden>Abra o painel pelo endereço HTTPS para instalar.</p>
<p><strong>Android</strong> Abra no Chrome e escolha <strong>Adicionar à tela inicial</strong> ou <strong>Instalar aplicativo</strong> no menu do navegador.</p>
<p><strong>iPhone ou iPad</strong> Abra no Safari, toque em <strong>Compartilhar</strong> e depois em <strong>Adicionar à Tela de Início</strong>. Ative <strong>Abrir como App da Web</strong> se a opção aparecer e toque em <strong>Adicionar</strong>.</p>
<p><strong>Computador</strong> No Chrome ou Edge, procure a opção de instalação no menu do navegador.</p>
<form method="dialog"><button type="submit">Fechar</button></form>
</dialog>
<dialog id="detail"><button id="close-detail" class="close" aria-label="Fechar detalhes">×</button><div id="detail-content"></div></dialog></body></html>
