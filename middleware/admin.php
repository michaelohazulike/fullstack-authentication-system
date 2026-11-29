<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function require_admin(): array
{
    $user = require_auth();

    if ($user['role'] !== 'admin') {

        http_response_code(403);

        exit('403 Forbidden: Administrator access required.');
    }

    return $user;
}
