<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Command-line access only.');
}

require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/PasswordReset.php';

$pdo = database();

$passed = 0;
$failed = 0;
$results = [];

// Create a unique fictional account for testing.
$email = 'integration-' . bin2hex(random_bytes(8))
    . '@example.com';

$password = 'TestPassword@2026';
$newPassword = 'UpdatedPassword@2026';

function check(string $name, bool $condition): void
{
    global $passed, $failed, $results;

    if ($condition) {

        $passed++;
        $results[] = "[PASS] " . $name;

    } else {

        $failed++;
        $results[] = "[FAIL] " . $name;
    }
}

try {

    $auth = new Auth();
    $recovery = new PasswordReset();

    // TEST 1: Database connectivity.
    check(
        'Database connection',
        (int) $pdo->query('SELECT 1')->fetchColumn() === 1
    );

    // TEST 2: Invalid email validation.
    $result = $auth->register(
        'Integration Test',
        'invalid-email',
        $password
    );

    check(
        'Invalid email rejected',
        !$result['success']
    );

    // TEST 3: Weak password validation.
    $result = $auth->register(
        'Integration Test',
        $email,
        '123'
    );

    check(
        'Short password rejected',
        !$result['success']
    );

    // TEST 4: Valid user registration.
    $result = $auth->register(
        'Integration Test',
        $email,
        $password
    );

    check(
        'User registration',
        $result['success']
    );

    if (!$result['success']) {
        throw new RuntimeException(
            'Test account registration failed.'
        );
    }

    // Retrieve the registered test account.
    $statement = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $statement->execute([$email]);
    $user = $statement->fetch();

    if (!$user) {
        throw new RuntimeException(
            'Test account not found.'
        );
    }

    $userId = (int) $user['id'];
    $originalVersion = (int) $user['auth_version'];

    // TEST 5: Default user permissions.
    check(
        'Default role is user',
        $user['role'] === 'user'
    );

    // TEST 6: Password hashing.
    check(
        'Password stored securely as a hash',
        $user['password_hash'] !== $password
        && password_verify(
            $password,
            $user['password_hash']
        )
    );

    // TEST 7: Duplicate email protection.
    $duplicate = $auth->register(
        'Duplicate Account',
        $email,
        $password
    );

    check(
        'Duplicate email rejected',
        !$duplicate['success']
    );

    // TEST 8: Incorrect password verification.
    check(
        'Incorrect password rejected',
        !password_verify(
            'IncorrectPassword',
            $user['password_hash']
        )
    );

    // TEST 9: Generate recovery token.
    $token = $recovery->createToken($email);

    check(
        'Password recovery token generated',
        is_string($token)
        && strlen($token) === 64
    );

    if (!is_string($token)) {
        throw new RuntimeException(
            'Recovery token generation failed.'
        );
    }

    // TEST 10: Token hashing.
    $statement = $pdo->prepare(
        "SELECT token_hash
         FROM password_resets
         WHERE user_id = ?
         AND used_at IS NULL"
    );

    $statement->execute([$userId]);
    $storedToken = $statement->fetchColumn();

    check(
        'Recovery token stored as a hash',
        $storedToken !== $token
        && $storedToken === hash('sha256', $token)
    );

    // TEST 11: Password recovery.
    check(
        'Password reset successful',
        $recovery->reset($token, $newPassword)
    );

    // Retrieve the updated account.
    $statement = $pdo->prepare(
        "SELECT password_hash, auth_version
         FROM users WHERE id = ?"
    );

    $statement->execute([$userId]);
    $updatedUser = $statement->fetch();

    // TEST 12: Old password invalidation.
    check(
        'Old password no longer valid',
        !password_verify(
            $password,
            $updatedUser['password_hash']
        )
    );

    // TEST 13: New password verification.
    check(
        'New password is valid',
        password_verify(
            $newPassword,
            $updatedUser['password_hash']
        )
    );

    // TEST 14: Session version update.
    check(
        'Authentication version incremented',
        (int) $updatedUser['auth_version']
            === $originalVersion + 1
    );

    // TEST 15: Prevent token reuse.
    check(
        'Used recovery token rejected',
        !$recovery->reset(
            $token,
            'AnotherPassword@2026'
        )
    );

    // TEST 16: Expired recovery token.
    $expiredToken = $recovery->createToken($email);

    if (!is_string($expiredToken)) {
        throw new RuntimeException(
            'Unable to create expiration test token.'
        );
    }

    $statement = $pdo->prepare(
        "UPDATE password_resets
         SET expires_at = NOW() - INTERVAL 1 MINUTE
         WHERE token_hash = ?"
    );

    $statement->execute([
        hash('sha256', $expiredToken)
    ]);

    check(
        'Expired recovery token rejected',
        !$recovery->reset(
            $expiredToken,
            'AnotherPassword@2026'
        )
    );

    // TEST 17: Security audit logging.
    $statement = $pdo->prepare(
        "SELECT COUNT(*) FROM audit_logs
         WHERE user_id = ?
         AND action = 'Password reset completed'"
    );

    $statement->execute([$userId]);

    check(
        'Password reset audit log recorded',
        (int) $statement->fetchColumn() >= 1
    );

} catch (Throwable $exception) {

    $failed++;

    $results[] = '[ERROR] '
        . $exception->getMessage();

} finally {

    // Remove only the unique test account
    // and its associated audit records.
    try {

        $statement = $pdo->prepare(
            "DELETE FROM audit_logs
             WHERE user_id IN (
                 SELECT id FROM users WHERE email = ?
             )"
        );

        $statement->execute([$email]);

        $statement = $pdo->prepare(
            "DELETE FROM users WHERE email = ?"
        );

        $statement->execute([$email]);

        $results[] = '[INFO] Test account cleanup completed.';

    } catch (Throwable $exception) {

        $failed++;

        $results[] = '[ERROR] Test cleanup failed.';
    }
}

// Display test results.
echo "\n";
echo "==========================================\n";
echo "     AUTHCORE AUTOMATED INTEGRATION TESTS\n";
echo "==========================================\n\n";

foreach ($results as $result) {
    echo $result . PHP_EOL;
}

echo "\n------------------------------------------\n";
echo "Passed: " . $passed . PHP_EOL;
echo "Failed: " . $failed . PHP_EOL;
echo "------------------------------------------\n";

if ($failed === 0) {
    echo "ALL TESTS PASSED.\n";
} else {
    echo "SOME TESTS FAILED.\n";
}

exit($failed === 0 ? 0 : 1);
