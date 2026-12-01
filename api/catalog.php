<?php
require_once __DIR__ . '/../lib/catalog.php';
header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-cache');
$catalogJson = storefrontCatalogJson(dirname($_SERVER['SCRIPT_NAME'], 2));
if ($catalogJson === null) {
    http_response_code(503);
}
echo 'const PRODUCTS = ' . ($catalogJson ?? 'null') . ';';
