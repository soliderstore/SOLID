<?php
declare(strict_types=1);

final class AdminAccessDenied extends RuntimeException
{
}

function findAdministrator(PDO $db, int $userId): ?array
{
    $query = $db->prepare('SELECT id, name, must_change_password FROM users WHERE id = ? AND is_admin = 1');
    $query->execute([$userId]);
    $admin = $query->fetch();
    return $admin === false ? null : $admin;
}

function adminActor(PDO $db, int $id): array
{
    $admin = findAdministrator($db, $id);
    if ($admin === null || $admin['must_change_password']) {
        throw new AdminAccessDenied('Acesso administrativo não autorizado.');
    }
    return $admin;
}
