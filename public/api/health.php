<?php

declare(strict_types=1);

require_once __DIR__ . '/../../middleware/api.php';

require_get();

try {

    $pdo = database();

    $pdo->query('SELECT 1');

    json_response([
        'success' => true,
        'application' => 'AuthCore',
        'version' => '0.4.0',
        'status' => 'operational',
        'database' => 'connected',
        'timestamp' => gmdate('c')
    ]);

} catch (Throwable $exception) {

    json_response([
        'success' => false,
        'application' => 'AuthCore',
        'status' => 'degraded',
        'message' => 'Service temporarily unavailable.'
    ], 503);
}
