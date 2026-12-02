<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/product-uploads.php';
require_once __DIR__ . '/storefront-routes.php';

function catalogImageUrl(string $reference, string $siteRoot): ?string {
    $reference = trim($reference);
    $path = rawurldecode((string) parse_url($reference, PHP_URL_PATH));
    if (preg_match('~^https?://~i', $reference) && filter_var($reference, FILTER_VALIDATE_URL)) {
        $requestHost = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
        $imageHost = parse_url($reference, PHP_URL_HOST);
        $localUpload = preg_match('~/(?:assets/images/uploads/[^/]+|api/product-image\.php)\z~i', $path);
        if (!$requestHost || strcasecmp($requestHost, $imageHost) !== 0 || !$localUpload) {
            return strtr($reference, ['"' => '%22', "'" => '%27', '<' => '%3C', '>' => '%3E']);
        }
    }

    if (preg_match('~(?:^|/)api/product-image\.php\z~i', $path)) {
        parse_str((string) parse_url($reference, PHP_URL_QUERY), $query);
        $filename = $query['file'] ?? '';
        if (!is_string($filename) || !isProductUploadFilename($filename)) {
            return null;
        }
        $path = 'assets/images/uploads/' . $filename;
    }

    if (!preg_match('~^(?:(?:\.\.?/)*|/(?:[^/]+/)*)assets/images/(products|uploads)/([^./\\\\\x00-\x1F]+\.(?:jpe?g|png|webp|gif))$~iD', $path, $parts)) {
        return null;
    }

    $directory = strtolower($parts[1]);
    $filename = $parts[2];
    $assetPath = '/assets/images/' . $directory . '/';
    $diskPath = $directory === 'uploads' ? PRODUCT_UPLOAD_DIRECTORY . '/' : __DIR__ . '/..' . $assetPath;

    if (!is_file($diskPath . $filename)) {
        static $legacyFiles = [];
        $imageKey = static fn(string $name): string => preg_replace('/\.jpeg$/', '.jpg', strtolower($name));
        if (!isset($legacyFiles[$directory])) {
            $legacyFiles[$directory] = [];
            $files = is_dir($diskPath) ? @scandir($diskPath) : [];
            foreach ($files ?: [] as $file) {
                if (is_file($diskPath . $file)) {
                    $legacyFiles[$directory][$imageKey($file)] = $file;
                }
            }
        }
        $filename = $legacyFiles[$directory][$imageKey($filename)] ?? null;
        if ($filename === null) {
            return null;
        }
    }

    if ($directory === 'uploads') {
        return isProductUploadFilename($filename) ? productUploadUrl($siteRoot, $filename) : null;
    }

    return $siteRoot . $assetPath . rawurlencode($filename);
}

function catalogBundledProductImages(array $product, string $siteRoot): array {
    $sku = strtoupper(trim((string) ($product['sku'] ?? '')));
    $name = strtolower(trim((string) ($product['name'] ?? '')));
    $originalPhotos = match ($sku) {
        'SOLID001' => ['M1.jpeg', 'M2.jpeg'],
        'SOLID002' => ['F1.jpeg', 'F2.jpeg'],
        default => match ($name) {
            'moletom rei dos reis', 'moletom masculino rei dos reis' => ['M1.jpeg', 'M2.jpeg'],
            'moletom feminino rei dos reis' => ['F1.jpeg', 'F2.jpeg'],
            default => [],
        },
    };

    $images = [];
    foreach ($originalPhotos ? [...$originalPhotos, 'estampa.jpeg'] : [] as $filename) {
        $url = catalogImageUrl('assets/images/products/' . $filename, $siteRoot);
        if ($url !== null) {
            $images[] = $url;
        }
    }
    return $images;
}

function catalogProductImages(array $product, string $siteRoot, array $bundledImages): array {
    $images = [];
    foreach ((array) ($product['images'] ?? []) as $reference) {
        $url = is_string($reference) ? catalogImageUrl($reference, $siteRoot) : null;
        if ($url !== null) {
            $images[] = $url;
        }
    }

    $print = $siteRoot . '/assets/images/products/estampa.jpeg';
    if (!$images || $images === [$print]) {
        $images = $bundledImages ?: $images;
    }

    return $images ?: [$siteRoot . '/assets/images/logo/logo.png'];
}

function catalogProducts(string $siteRoot, ?PDO $db = null): array {
    $rows = ($db ?? database())->query('SELECT id, data FROM products WHERE active = 1 ORDER BY id')->fetchAll();
    return array_map(function ($row) use ($siteRoot) {
        $item = json_decode($row['data'], true);
        $item['id'] = (int) $row['id'];
        $item['url'] = storefrontProductUrl($siteRoot, (string) ($item['name'] ?? ''), $item['id']);
        $item['fallbackImages'] = catalogBundledProductImages($item, $siteRoot);
        $item['images'] = catalogProductImages($item, $siteRoot, $item['fallbackImages']);
        return $item;
    }, $rows);
}

function storefrontCatalog(string $siteRoot): ?array
{
    try {
        return catalogProducts(rtrim($siteRoot, '/\\'));
    } catch (PDOException | JsonException $error) {
        error_log('Storefront catalog error: ' . $error->getMessage());
        return null;
    }
}

function encodeStorefrontCatalog(?array $products): ?string
{
    if ($products === null) return null;
    try {
        return json_encode(
            $products,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    } catch (JsonException $error) {
        error_log('Storefront catalog error: ' . $error->getMessage());
        return null;
    }
}

function storefrontCatalogJson(string $siteRoot): ?string
{
    return encodeStorefrontCatalog(storefrontCatalog($siteRoot));
}

function renderStorefrontCatalog(string $siteRoot): void
{
    renderStorefrontCatalogProducts(storefrontCatalog($siteRoot));
}

function renderStorefrontCatalogProducts(?array $products): void
{
    echo '<script>const PRODUCTS = ' . (encodeStorefrontCatalog($products) ?? 'null') . ';</script>';
}
