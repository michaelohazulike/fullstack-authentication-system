<?php

declare(strict_types=1);

require_once __DIR__ . '/../../middleware/api.php';

require_get();

require_api_admin();

$pdo = database();

$statistics = $pdo->query(
    "SELECT
        COUNT(*) AS total_users,
        COALESCE(SUM(status = 'active'), 0)
            AS active_users,
        COALESCE(SUM(status = 'suspended'), 0)
            AS suspended_users,
        COALESCE(SUM(role = 'admin'), 0)
            AS administrators
     FROM users"
)->fetch();

$failedLogins = $pdo->query(
    "SELECT COUNT(*)
     FROM login_attempts
     WHERE successful = 0
     AND attempted_at >= NOW() - INTERVAL 24 HOUR"
)->fetchColumn();

json_response([
    'success' => true,
    'data' => [
        'total_users' => (int) $statistics['total_users'],
        'active_users' => (int) $statistics['active_users'],
        'suspended_users' => (int) $statistics['suspended_users'],
        'administrators' => (int) $statistics['administrators'],
        'failed_logins_24h' => (int) $failedLogins
    ]
]);
