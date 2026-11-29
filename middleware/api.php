<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

function json_response(
    array $data,
    int $status = 200
): void {

    http_response_code($status);

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');

    echo json_encode(
        $data,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_SLASHES |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

set_exception_handler(function (Throwable $exception): void {

    error_log('AuthCore API error: ' . get_class($exception));

    json_response([
        'success' => false,
        'message' => 'Internal server error.'
    ], 500);

});

function require_get(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {

        header('Allow: GET');

        json_response([
            'success' => false,
            'message' => 'Method not allowed.'
        ], 405);
    }
}

function require_api_auth(): array
{
    $userId = $_SESSION['user_id'] ?? null;
    $lastActivity = $_SESSION['last_activity'] ?? 0;

    if (!$userId || time() - $lastActivity > 1800) {

        $_SESSION = [];
        session_regenerate_id(true);

        json_response([
            'success' => false,
            'message' => 'Authentication required.'
        ], 401);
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

        json_response([
            'success' => false,
            'message' => 'Account access denied.'
        ], 403);
    }

    $_SESSION['last_activity'] = time();

    return $user;
}

function require_api_admin(): array
{
    $user = require_api_auth();

    if ($user['role'] !== 'admin') {

        json_response([
            'success' => false,
            'message' => 'Administrator access required.'
        ], 403);
    }

    return $user;
}
