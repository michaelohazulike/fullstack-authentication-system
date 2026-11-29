<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

class Auth
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = database();
    }

    public function register(
        string $name,
        string $email,
        string $password
    ): array {

        $name = trim($name);
        $email = strtolower(trim($email));

        if (mb_strlen($name) < 2 ||
            mb_strlen($name) > 100) {

            return [
                'success' => false,
                'message' => 'Enter a valid full name.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 191) {

            return [
                'success' => false,
                'message' => 'Enter a valid email address.'
            ];
        }

        if (strlen($password) < 12 ||
            strlen($password) > 72 ||
            strpos($password, "\0") !== false) {

            return [
                'success' => false,
                'message' => 'Use a password of 12–72 bytes without null characters.'
            ];
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {
            $statement = $this->pdo->prepare(
                "INSERT INTO users
                (name, email, password_hash, role)
                VALUES (:name, :email, :password, 'user')"
            );

            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password' => $passwordHash
            ]);

            return [
                'success' => true,
                'message' => 'Account created successfully.'
            ];

        } catch (PDOException $exception) {

            if ((int) ($exception->errorInfo[1] ?? 0)
                === 1062) {

                return [
                    'success' => false,
                    'message' => 'Unable to register with these details.'
                ];
            }

            error_log('AuthCore registration database error.');

            return [
                'success' => false,
                'message' => 'Registration failed. Please try again.'
            ];
        }
    }
}
