<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/storefront-routes.php';

$path = substr(storefrontRequestPath(), strlen(storefrontUrl()));
if (in_array(strtolower($path), ['index.php', 'index.html'], true)) {
    storefrontRedirect(storefrontPageUrl('index'));
}

if (preg_match('~^(?:pages/)?([a-z]+)\.(?:php|html)$~iD', $path, $legacy)) {
    $page = strtolower($legacy[1]);
    if ($page === 'product') {
        require __DIR__ . '/pages/product.php';
        return;
    }
    if (isset(STOREFRONT_PAGES[$page])) {
        storefrontRedirect(storefrontPageUrl($page));
    }
}

if (preg_match('~^[a-z0-9-]+/p/[a-f0-9]{16}/?$~iD', $path)) {
    require __DIR__ . '/pages/product.php';
    return;
}

$page = array_search(rtrim($path, '/'), STOREFRONT_PAGES, true);
if ($page !== false && $page !== 'index') {
    if ($path !== STOREFRONT_PAGES[$page]) {
        storefrontRedirect(storefrontPageUrl($page));
    }
    require __DIR__ . '/pages/' . $page . '.php';
    return;
}

http_response_code(404);
