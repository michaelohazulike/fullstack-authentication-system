<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = database();
    $pdo->query('SELECT 1');

    echo "SUCCESS: AuthCore database connected.\n";
} catch (Throwable $exception) {
    echo "ERROR: Database connection failed.\n";
    exit(1);
}
