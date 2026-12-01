<?php
declare(strict_types=1);

final class DatabaseConfigurationException extends PDOException
{
}

function database(): PDO
{
    $localFile = __DIR__ . '/database.local.php';
    try {
        $local = is_file($localFile) ? require $localFile : [];
    } catch (ParseError $error) {
        throw new DatabaseConfigurationException('config/database.local.php contém um erro de sintaxe.', 0, $error);
    }
    if (!is_array($local)) {
        throw new DatabaseConfigurationException('config/database.local.php deve retornar um array.');
    }

    $server = strtolower(trim((string)($_SERVER['SERVER_NAME'] ?? ''), '[]'));
    $isLocal = PHP_SAPI === 'cli' || in_array($server, ['localhost', '127.0.0.1', '::1'], true);
    $defaults = $isLocal ? ['host' => '127.0.0.1', 'name' => 'solid', 'user' => 'root', 'password' => ''] : [];
    $settings = [];
    $missing = [];

    foreach (['host', 'name', 'user', 'password'] as $key) {
        $variable = 'DB_' . strtoupper($key);
        $value = getenv($variable);
        if ($value === false || ($key !== 'password' && $value === '')) {
            $value = $local[$key] ?? $defaults[$key] ?? null;
        }
        if (!is_string($value) || ($key !== 'password' && trim($value) === '')) {
            $missing[] = $variable;
        }
        $settings[$key] = $value;
    }

    if ($missing) {
        throw new DatabaseConfigurationException(
            'Configuração do banco incompleta. Defina em config/database.local.php ou no ambiente: ' . implode(', ', $missing)
        );
    }

    return new PDO(
        'mysql:host=' . $settings['host'] . ';dbname=' . $settings['name'] . ';charset=utf8mb4',
        $settings['user'],
        $settings['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
