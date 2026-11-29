<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

class PasswordReset
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = database();
    }

    public function createToken(string $email): ?string
    {
        $email = strtolower(trim($email));

        $this->pdo->beginTransaction();

        try {

            $statement = $this->pdo->prepare(
                "SELECT id FROM users
                 WHERE email = ?
                 AND status = 'active'
                 FOR UPDATE"
            );

            $statement->execute([$email]);
            $user = $statement->fetch();

            if (!$user) {
                $this->pdo->rollBack();
                return null;
            }

            // Invalidate previous recovery tokens.
            $statement = $this->pdo->prepare(
                "UPDATE password_resets
                 SET used_at = NOW()
                 WHERE user_id = ?
                 AND used_at IS NULL"
            );

            $statement->execute([$user['id']]);

            // Generate a cryptographically random token.
            $token = bin2hex(random_bytes(32));

            $tokenHash = hash('sha256', $token);

            $statement = $this->pdo->prepare(
                "INSERT INTO password_resets
                 (user_id, token_hash, expires_at)
                 VALUES (?, ?, DATE_ADD(
                    NOW(), INTERVAL 30 MINUTE
                 ))"
            );

            $statement->execute([
                $user['id'],
                $tokenHash
            ]);

            $this->pdo->commit();

            return $token;

        } catch (Throwable $exception) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    public function reset(
        string $token,
        string $password
    ): bool {

        if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return false;
        }

        if (strlen($password) < 12 ||
            strlen($password) > 72 ||
            strpos($password, "\0") !== false) {

            return false;
        }

        $tokenHash = hash('sha256', $token);

        $statement = $this->pdo->prepare(
            "SELECT user_id FROM password_resets
             WHERE token_hash = ?"
        );

        $statement->execute([$tokenHash]);

        $userId = $statement->fetchColumn();

        if ($userId === false) {
            return false;
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $this->pdo->beginTransaction();

        try {

            // Lock the account before updating tokens.
            $statement = $this->pdo->prepare(
                "SELECT id FROM users
                 WHERE id = ?
                 AND status = 'active'
                 FOR UPDATE"
            );

            $statement->execute([$userId]);

            if (!$statement->fetch()) {
                $this->pdo->rollBack();
                return false;
            }

            $statement = $this->pdo->prepare(
                "SELECT id FROM password_resets
                 WHERE token_hash = ?
                 AND user_id = ?
                 AND used_at IS NULL
                 AND expires_at > NOW()
                 FOR UPDATE"
            );

            $statement->execute([
                $tokenHash,
                $userId
            ]);

            if (!$statement->fetch()) {
                $this->pdo->rollBack();
                return false;
            }

            // Update password and invalidate old sessions.
            $statement = $this->pdo->prepare(
                "UPDATE users
                 SET password_hash = ?,
                     auth_version = auth_version + 1
                 WHERE id = ?"
            );

            $statement->execute([
                $passwordHash,
                $userId
            ]);

            // Invalidate all outstanding reset tokens.
            $statement = $this->pdo->prepare(
                "UPDATE password_resets
                 SET used_at = NOW()
                 WHERE user_id = ?
                 AND used_at IS NULL"
            );

            $statement->execute([$userId]);

            $statement = $this->pdo->prepare(
                "INSERT INTO audit_logs
                 (user_id, action)
                 VALUES (?, 'Password reset completed')"
            );

            $statement->execute([$userId]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $exception) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            error_log('AuthCore password reset failed.');

            return false;
        }
    }
}
