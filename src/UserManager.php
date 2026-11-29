<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

class UserManager
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = database();
    }

    public function changeStatus(
        int $adminId,
        int $userId,
        string $status
    ): bool {

        if ($adminId === $userId) {
            return false;
        }

        if (!in_array(
            $status,
            ['active', 'suspended'],
            true
        )) {
            return false;
        }

        try {

            $this->pdo->beginTransaction();

            // Confirm administrator permissions.
            $statement = $this->pdo->prepare(
                "SELECT role, status FROM users
                 WHERE id = ? FOR UPDATE"
            );

            $statement->execute([$adminId]);
            $admin = $statement->fetch();

            if (!$admin ||
                $admin['role'] !== 'admin' ||
                $admin['status'] !== 'active') {

                $this->pdo->rollBack();
                return false;
            }

            // Administrators can manage standard users only.
            $statement = $this->pdo->prepare(
                "UPDATE users SET status = ?
                 WHERE id = ?
                 AND role = 'user'
                 AND status <> ?"
            );

            $statement->execute([
                $status,
                $userId,
                $status
            ]);

            if ($statement->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            // Record the administrative action.
            $action = $status === 'suspended'
                ? 'Suspended account #' . $userId
                : 'Activated account #' . $userId;

            $statement = $this->pdo->prepare(
                "INSERT INTO audit_logs
                 (user_id, action, ip_address)
                 VALUES (?, ?, ?)"
            );

            $statement->execute([
                $adminId,
                $action,
                $_SERVER['REMOTE_ADDR'] ?? null
            ]);

            $this->pdo->commit();

            return true;

        } catch (Throwable $exception) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            error_log('AuthCore account management failed.');

            return false;
        }
    }
}
