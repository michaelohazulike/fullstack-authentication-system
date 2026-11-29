<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Login.php';

header('Cache-Control: no-store');

$message = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = post_string('email');
    $password = post_string('password');

    if (!verify_csrf(post_string('csrf_token'))) {

        $message = 'Invalid security token. Refresh and try again.';

    } else {

        $login = new Login();

        $result = $login->authenticate(
            $email,
            $password
        );

        if ($result['success']) {
            header('Location: dashboard.php');
            exit;
        }

        $message = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign In | AuthCore</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="auth-container">

    <div class="brand">AUTHCORE<span>.</span></div>

    <div class="subtitle">
        IDENTITY & ACCESS MANAGEMENT
    </div>

    <h1>Welcome back</h1>

    <p class="description">
        Sign in to access your account.
    </p>

    <?php if ($message !== ''): ?>

        <div class="message error" role="alert">
            <?= escape($message) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= escape(csrf_token()) ?>">

        <label for="email">Email Address</label>

        <input type="email"
               id="email"
               name="email"
               value="<?= escape($email) ?>"
               placeholder="name@example.com"
               autocomplete="email"
               maxlength="191"
               required>

        <label for="password">Password</label>

        <input type="password"
               id="password"
               name="password"
               placeholder="Enter your password"
               autocomplete="current-password"
               required>

        <button type="submit">
            Sign In
        </button>

    </form>

    <p class="auth-link">
        Don't have an account?
        <a href="register.php">Create account</a>
    </p>

    <footer>
        AuthCore Identity Management System
        <br>
        A BINZTECH TECHNOLOGIES Project
    </footer>

</main>

</body>
</html>
