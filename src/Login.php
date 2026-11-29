<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

class Login
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = database();
    }

    public function authenticate(
        string $email,
        string $password
    ): array {

        $email = strtolower(trim($email));
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 191
            || strlen($password) > 72
            || $password === ''
            || strpos($password, "\0") !== false) {

            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        // Check recent failed attempts by email.
        $statement = $this->pdo->prepare(
            "SELECT COUNT(*) FROM login_attempts
             WHERE email = ?
             AND successful = 0
             AND attempted_at >= NOW() - INTERVAL 15 MINUTE"
        );

        $statement->execute([$email]);
        $emailAttempts = (int) $statement->fetchColumn();

        // Check recent failed attempts by IP address.
        $statement = $this->pdo->prepare(
            "SELECT COUNT(*) FROM login_attempts
             WHERE ip_address = ?
             AND successful = 0
             AND attempted_at >= NOW() - INTERVAL 15 MINUTE"
        );

        $statement->execute([$ip]);
        $ipAttempts = (int) $statement->fetchColumn();

        if ($emailAttempts >= 5 || $ipAttempts >= 20) {

            return [
                'success' => false,
                'message' => 'Too many login attempts. Try again later.'
            ];
        }

        // Retrieve account.
        $statement = $this->pdo->prepare(
            "SELECT id, name, email, password_hash, role, status, auth_version
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $statement->execute([$email]);
        $user = $statement->fetch();

        // Verify the stored password hash.
        $valid = false;

        if ($user) {
            $valid = password_verify(
                $password,
                $user['password_hash']
            );
        } else {
            // Perform password hashing work even
            // when the account does not exist.
            password_hash($password, PASSWORD_DEFAULT);
        }

        if (!$user || !$valid || $user['status'] !== 'active') {

            $this->recordAttempt($email, $ip, false);

            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        // Prevent session fixation.
        if (!session_regenerate_id(true)) {
            return [
                'success' => false,
                'message' => 'Unable to establish a session.'
            ];
        }

       $_SESSION = [
    'user_id' => (int) $user['id'],
    'auth_version' => (int) $user['auth_version'],
    'login_time' => time(),
    'last_activity' => time()
];

        $this->recordAttempt($email, $ip, true);

        // Update login history.
        $statement = $this->pdo->prepare(
            "UPDATE users
             SET last_login_at = NOW()
             WHERE id = ?"
        );

        $statement->execute([$user['id']]);

        return [
            'success' => true,
            'message' => 'Login successful.'
        ];
    }

    private function recordAttempt(
        string $email,
        string $ip,
        bool $successful
    ): void {

        $statement = $this->pdo->prepare(
            "INSERT INTO login_attempts
             (email, ip_address, successful)
             VALUES (?, ?, ?)"
        );

        $statement->execute([
            $email,
            $ip,
            $successful ? 1 : 0
        ]);
    }
}
