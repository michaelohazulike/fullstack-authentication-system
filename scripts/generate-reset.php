<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Command-line access only.');
}

require_once __DIR__ . '/../src/PasswordReset.php';

$email = $argv[1] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Usage: php generate-reset.php email@example.com\n";
    exit(1);
}

try {

    $recovery = new PasswordReset();

    $token = $recovery->createToken($email);

    if ($token === null) {
        echo "No active account found.\n";
        exit(1);
    }

    echo "Password recovery link generated.\n\n";

    echo "http://127.0.0.1:8000/reset-password.php?token="
        . $token . "\n\n";

    echo "Expires in 30 minutes.\n";
    echo "For local testing only.\n";

} catch (Throwable $exception) {

    echo "Unable to generate recovery link.\n";
    exit(1);
}
