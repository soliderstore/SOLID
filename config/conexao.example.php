<?php
declare(strict_types=1);

final class DatabaseConfigurationException extends PDOException
{
}

function database(): PDO
{
    $server = strtolower(trim((string)($_SERVER['SERVER_NAME'] ?? ''), '[]'));
    $isLocal = in_array($server, ['localhost', '127.0.0.1', '::1'], true)
        || (PHP_SAPI === 'cli' && PHP_OS_FAMILY === 'Windows');

    // No servidor, preencha este bloco no arquivo privado config/conexao.php.
    $settings = $isLocal ? [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'solid',
        'user' => 'root',
        'password' => '',
    ] : [
        'host' => '',
        'port' => '3306',
        'name' => '',
        'user' => '',
        'password' => '',
    ];

    foreach ($settings as $key => $default) {
        $value = getenv('DB_' . strtoupper($key));
        if ($value !== false && ($key === 'password' || $value !== '')) {
            $settings[$key] = $value;
        }
    }

    if ($settings['host'] === '' || $settings['name'] === '' || $settings['user'] === '') {
        throw new DatabaseConfigurationException('Preencha servidor, banco e usuário em config/conexao.php.');
    }

    $port = filter_var($settings['port'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
    if ($port === false) {
        throw new DatabaseConfigurationException('A porta do MySQL deve estar entre 1 e 65535.');
    }

    return new PDO(
        'mysql:host=' . $settings['host'] . ';port=' . $port . ';dbname=' . $settings['name'] . ';charset=utf8mb4',
        $settings['user'],
        $settings['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
