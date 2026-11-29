<?php

declare(strict_types=1);

require_once __DIR__ . '/../../middleware/api.php';

require_get();

$user = require_api_auth();

json_response([
    'success' => true,
    'message' => 'Account retrieved successfully.',
    'data' => [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'status' => $user['status'],
        'created_at' => $user['created_at'],
        'last_login_at' => $user['last_login_at']
    ]
]);
