<?php
declare(strict_types=1);

const STOREFRONT_PAGES = [
    'index' => '',
    'shop' => 'shop',
    'about' => 'sobre',
    'collections' => 'colecoes',
    'contact' => 'contato',
    'cart' => 'carrinho',
    'checkout' => 'finalizar-compra',
    'wishlist' => 'favoritos',
    'login' => 'entrar',
    'register' => 'cadastro',
    'profile' => 'minha-conta',
];

function storefrontRequestPath(): string
{
    return explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
}

function storefrontRoot(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    if (preg_match('~^(.*)/(?:pages|api|admin)/[^/]+\.php$~', $script, $match)) {
        return $match[1];
    }
    if (preg_match('~^(.*)/[a-z0-9-]+/p/[a-f0-9]{16}/?$~iD', storefrontRequestPath(), $match)) {
        return $match[1];
    }
    return rtrim(dirname(rtrim($script, '/')), '/\\');
}

function storefrontUrl(string $path = ''): string
{
    return storefrontRoot() . '/' . ltrim($path, '/');
}

function storefrontPageUrl(string $page): string
{
    return storefrontUrl(STOREFRONT_PAGES[$page]);
}

function storefrontRedirect(string $url, ?string $query = null): never
{
    $query ??= $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $url . ($query === '' ? '' : '?' . $query), true, 302);
    exit;
}

function storefrontProductCode(int $id): string
{
    return strtoupper(substr(hash('sha256', 'solid-product:' . $id), 0, 16));
}

function storefrontProductUrl(string $siteRoot, string $name, int $id): string
{
    $ascii = function_exists('iconv') ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name) : $name;
    $slug = trim(preg_replace('~[^a-z0-9]+~', '-', strtolower($ascii === false ? $name : $ascii)), '-');
    $slug = rtrim(substr($slug, 0, 96), '-');
    return $siteRoot . '/' . ($slug === '' ? 'produto' : $slug) . '/p/' . storefrontProductCode($id);
}
