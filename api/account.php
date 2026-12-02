<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../lib/http-response.php';
require_once __DIR__ . '/../lib/newsletter.php';
require_once __DIR__ . '/../lib/registration-validation.php';

function input(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function text(array $data, string $key, bool $required = false): string
{
    $value = trim((string)($data[$key] ?? ''));
    if ($required && $value === '') {
        sendJsonResponse(['ok' => false, 'message' => 'Preencha todos os campos obrigatórios.'], 422);
    }
    return $value;
}

function validateAccountFieldLimits(array $data, bool $includePassword = false): void
{
    $limits = [
        'name' => ['Nome completo', 50], 'email' => ['E-mail', 50],
        'phone' => ['WhatsApp', 15], 'cpf' => ['CPF', 14], 'zip' => ['CEP', 9],
        'address' => ['Rua / Avenida', 50], 'number' => ['Número', 50],
        'complement' => ['Complemento', 50], 'neighborhood' => ['Bairro', 50], 'city' => ['Cidade / UF', 50],
    ];
    if ($includePassword) $limits['password'] = ['Senha', 50];
    foreach ($limits as $key => [$label, $limit]) {
        $value = $data[$key] ?? '';
        if (!is_string($value) || mb_strlen($value, 'UTF-8') > $limit) {
            sendJsonResponse(['ok' => false, 'message' => "O campo {$label} aceita até {$limit} caracteres."], 422);
        }
    }
}

function accountResidenceNumber(array $data): string
{
    $number = text($data, 'number', true);
    if (!preg_match('/^[0-9]+$/D', $number)) {
        sendJsonResponse(['ok' => false, 'message' => 'O número da residência deve conter apenas números.'], 422);
    }
    return $number;
}

function accountCpf(array $data, PDO $db, int $excludeId = 0): string
{
    $raw = text($data, 'cpf');
    $cpf = preg_replace('/[.\s-]/', '', $raw);
    if ($raw !== '' && !preg_match('/^[0-9]{11}$/', $cpf)) {
        sendJsonResponse(['ok' => false, 'message' => 'Informe um CPF com 11 dígitos.'], 422);
    }
    if ($cpf !== '') {
        $check = $db->prepare("SELECT id FROM users WHERE REPLACE(REPLACE(REPLACE(TRIM(cpf), '.', ''), '-', ''), ' ', '') = ? AND id != ? LIMIT 1");
        $check->execute([$cpf, $excludeId]);
        if ($check->fetch()) sendJsonResponse(['ok' => false, 'message' => 'Este CPF já está em uso.'], 409);
    }
    return $cpf;
}

function userData(array $user): array
{
    return [
        'id' => (int)$user['id'],
        'isAdmin' => !empty($user['is_admin']),
        'name' => $user['name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'cpf' => $user['cpf'] ?? '',
        'zip' => $user['zip'],
        'address' => $user['address'],
        'number' => $user['address_number'],
        'complement' => $user['complement'] ?? '',
        'neighborhood' => $user['neighborhood'],
        'city' => $user['city'],
        'newsletter' => (bool)$user['newsletter'],
        'couponUsed' => (bool)($user['coupon_used'] ?? false),
        'profileImage' => $user['profile_image'] ?? '',
    ];
}

function currentUser(PDO $db): array
{
    $id = (int)($_SESSION['user_id'] ?? 0);
    if ($id === 0) {
        sendJsonResponse(['ok' => false, 'message' => 'Faça login para continuar.'], 401);
    }

    $query = $db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $query->execute([$id]);
    $user = $query->fetch();
    if (!$user) {
        session_destroy();
        sendJsonResponse(['ok' => false, 'message' => 'Sessão inválida.'], 401);
    }
    return $user;
}

function imageValue(array $data, string $current = ''): string
{
    $image = (string)($data['profileImage'] ?? $current);
    if ($image === '') return '';
    if (!preg_match('~^data:image/(jpeg|png|webp|gif);base64,~', $image, $match)) {
        sendJsonResponse(['ok' => false, 'message' => 'A foto de perfil é inválida.'], 422);
    }
    $bytes = base64_decode(substr($image, strlen($match[0])), true);
    $info = $bytes !== false ? @getimagesizefromstring($bytes) : false;
    if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
        sendJsonResponse(['ok' => false, 'message' => 'Escolha um arquivo de imagem válido.'], 422);
    }
    return $image;
}

$data = input();
$action = (string)($data['action'] ?? '');

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    sendJsonResponse(['ok' => true]);
}

if ($action === 'session' && empty($_SESSION['user_id'])) {
    sendJsonResponse(['ok' => false, 'message' => 'Faça login para continuar.'], 401);
}

try {
    $db = database();
    if ($action === 'register') {
        validateAccountFieldLimits($data, true);
        $name = text($data, 'name', true);
        $residenceNumber = accountResidenceNumber($data);
        $email = strtolower(text($data, 'email', true));
        $password = (string)($data['password'] ?? '');
        $validationError = registrationEmailError($email) ?? registrationCpfError(text($data, 'cpf'));
        if ($validationError !== null) {
            sendJsonResponse(['ok' => false, 'message' => $validationError], 422);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            sendJsonResponse(['ok' => false, 'message' => 'Informe um e-mail válido e uma senha com pelo menos 6 caracteres.'], 422);
        }

        $check = $db->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) sendJsonResponse(['ok' => false, 'message' => 'Já existe uma conta com este e-mail.'], 409);

        $cpf = accountCpf($data, $db);
        $insert = $db->prepare('INSERT INTO users (name, email, password_hash, phone, cpf, zip, address, address_number, complement, neighborhood, city, newsletter, profile_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $insert->execute([
            $name, $email, password_hash($password, PASSWORD_DEFAULT), text($data, 'phone', true), $cpf,
            text($data, 'zip', true), text($data, 'address', true), $residenceNumber, text($data, 'complement'),
            text($data, 'neighborhood', true), text($data, 'city', true), !empty($data['newsletter']) ? 1 : 0, ''
        ]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$db->lastInsertId();
        $user = currentUser($db);
        try {
            $db->prepare("INSERT INTO admin_events (user_id, message) VALUES (?, ?)")->execute([$user["id"], "Novo cadastro na loja"]);
        } catch (PDOException $eventError) { error_log("Registration event: " . $eventError->getMessage()); }
        $newsletterMessage = newsletterAccountSubscribe($user, []);
        sendJsonResponse(['ok' => true, 'user' => userData($user), 'newsletterMessage' => $newsletterMessage]);
    }

    if ($action === 'login') {
        $email = strtolower(text($data, 'email', true));
        $password = (string)($data['password'] ?? '');
        $query = $db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $query->execute([$email]);
        $user = $query->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            sendJsonResponse(['ok' => false, 'message' => 'E-mail ou senha incorretos.'], 401);
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        sendJsonResponse(['ok' => true, 'user' => userData($user)]);
    }

    if ($action === 'session') {
        $user = currentUser($db);
        sendJsonResponse(['ok' => true, 'user' => userData($user)]);
    }

    if ($action === 'coupon_status') {
        $user = currentUser($db);
        sendJsonResponse(['ok' => true, 'couponUsed' => (bool)$user['coupon_used']]);
    }

    if ($action === 'redeem_coupon') {
        $user = currentUser($db);
        if ((bool)$user['coupon_used']) {
            sendJsonResponse(['ok' => false, 'message' => 'Este cupom já foi usado nesta conta.'], 409);
        }

        $redeem = $db->prepare('UPDATE users SET coupon_used = 1 WHERE id = ? AND coupon_used = 0');
        $redeem->execute([$user['id']]);
        if ($redeem->rowCount() !== 1) {
            sendJsonResponse(['ok' => false, 'message' => 'Este cupom já foi usado nesta conta.'], 409);
        }
        sendJsonResponse(['ok' => true]);
    }

    if ($action === 'photo') {
        $current = currentUser($db);
        $photo = imageValue($data);
        if ($photo === '') sendJsonResponse(['ok' => false, 'message' => 'Escolha uma foto.'], 422);
        $update = $db->prepare('UPDATE users SET profile_image = ? WHERE id = ?');
        $update->execute([$photo, $current['id']]);
        sendJsonResponse(['ok' => true, 'user' => userData(currentUser($db))]);
    }

    if ($action === 'update') {
        $current = currentUser($db);
        validateAccountFieldLimits($data);
        $name = text($data, 'name', true);
        $residenceNumber = accountResidenceNumber($data);
        $email = strtolower(text($data, 'email', true));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendJsonResponse(['ok' => false, 'message' => 'Informe um e-mail válido.'], 422);

        $check = $db->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $check->execute([$email, $current['id']]);
        if ($check->fetch()) sendJsonResponse(['ok' => false, 'message' => 'Este e-mail já está em uso.'], 409);

        $cpf = accountCpf($data, $db, (int)$current['id']);
        if ((bool)$current['newsletter'] && (empty($data['newsletter']) || $email !== $current['email'])) {
            try { newsletterRemove($current['email']); }
            catch (RuntimeException $error) { sendJsonResponse(['ok' => false, 'message' => 'Não foi possível atualizar sua inscrição de e-mail. Tente novamente mais tarde.'], 503); }
        }
        $update = $db->prepare('UPDATE users SET name = ?, email = ?, phone = ?, cpf = ?, zip = ?, address = ?, address_number = ?, complement = ?, neighborhood = ?, city = ?, newsletter = ?, profile_image = ? WHERE id = ?');
        $update->execute([
            $name, $email, text($data, 'phone', true), $cpf, text($data, 'zip', true), text($data, 'address', true), $residenceNumber, text($data, 'complement'), text($data, 'neighborhood', true), text($data, 'city', true), !empty($data['newsletter']) ? 1 : 0, imageValue($data, $current['profile_image'] ?? ''), $current['id']
        ]);
        $updatedUser = currentUser($db);
        $newsletterMessage = newsletterAccountSubscribe($updatedUser, $current);
        sendJsonResponse(['ok' => true, 'user' => userData($updatedUser), 'newsletterMessage' => $newsletterMessage]);
    }

    sendJsonResponse(['ok' => false, 'message' => 'Ação inválida.'], 400);
} catch (PDOException $error) {
    if ((int)($error->errorInfo[1] ?? 0) === 1062) {
        $field = str_contains($error->getMessage(), 'cpf') ? 'CPF' : 'e-mail';
        sendJsonResponse(['ok' => false, 'message' => "Este {$field} já está em uso."], 409);
    }
    error_log('Account database error: ' . $error->getMessage());
    if ($action === 'login' || $action === 'session') {
        sendJsonResponse(['ok' => false, 'message' => 'O serviço de login está indisponível. Tente novamente mais tarde.'], 503);
    }
    sendJsonResponse([
        'ok' => false,
        'message' => 'Não foi possível salvar os dados. Tente novamente mais tarde.',
    ], 500);
}
