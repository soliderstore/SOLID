<?php
declare(strict_types=1);

function sendJsonResponse(array $payload, int $status = 200, int $encoding = JSON_UNESCAPED_UNICODE): never
{
    http_response_code($status);
    echo json_encode($payload, $encoding);
    exit;
}
