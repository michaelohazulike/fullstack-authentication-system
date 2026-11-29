<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

function require_auth(): array
{
    header('Cache-Control: no-store');

    $userId = $_SESSION['user_id'] ?? null;
    $lastActivity = $_SESSION['last_activity'] ?? 0;

    // Expire inactive sessions after 30 minutes.
    if (!$userId || time() - $lastActivity > 1800) {

        $_SESSION = [];
        session_regenerate_id(true);

        header('Location: login.php');
        exit;
    }

    $pdo = database();

    $statement = $pdo->prepare(
        "SELECT id, name, email, role, status,
                created_at, last_login_at, auth_version
         FROM users
         WHERE id = ?
         LIMIT 1"
    );

    $statement->execute([$userId]);
    $user = $statement->fetch();

  if (!$user ||
    $user['status'] !== 'active' ||
    (int) ($_SESSION['auth_version'] ?? 0)
        !== (int) $user['auth_version']) {

        $_SESSION = [];
        session_regenerate_id(true);

        header('Location: login.php');
        exit;
    }

    $_SESSION['last_activity'] = time();

    return $user;
}
