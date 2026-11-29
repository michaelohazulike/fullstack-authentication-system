<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Auth.php';

header('Cache-Control: no-store');

$message = '';
$success = false;
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = post_string('name');
    $email = post_string('email');
    $password = post_string('password');
    $confirmPassword = post_string('confirm_password');

    if (!verify_csrf(post_string('csrf_token'))) {

        $message = 'Invalid security token. Refresh and try again.';

    } elseif ($password !== $confirmPassword) {

        $message = 'Passwords do not match.';

    } else {

        $auth = new Auth();

        $result = $auth->register(
            $name,
            $email,
            $password
        );

        $success = $result['success'];
        $message = $result['message'];

        if ($success) {
            $name = '';
            $email = '';
            unset($_SESSION['csrf_token']);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create Account | AuthCore</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="auth-container">

    <div class="brand">AUTHCORE<span>.</span></div>

    <div class="subtitle">
        IDENTITY & ACCESS MANAGEMENT
    </div>

    <h1>Create your account</h1>

    <p class="description">
        Get started with your AuthCore account.
    </p>

    <?php if ($message !== ''): ?>

        <div class="message <?= $success ? 'success' : 'error' ?>"
             role="status">

            <?= escape($message) ?>

        </div>

    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= escape(csrf_token()) ?>">

        <label for="name">Full Name</label>
        <input type="text"
               id="name"
               name="name"
               value="<?= escape($name) ?>"
               placeholder="Enter your full name"
               autocomplete="name"
               maxlength="100"
               required>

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
               placeholder="Minimum 12 characters"
               autocomplete="new-password"
               minlength="12"
               required>

        <label for="confirm_password">
            Confirm Password
        </label>

        <input type="password"
               id="confirm_password"
               name="confirm_password"
               placeholder="Repeat your password"
               autocomplete="new-password"
               required>

        <button type="submit">
            Create Account
        </button>

    </form>
<p class="auth-link">
    Already have an account?
    <a href="login.php">Sign in</a>
</p>
    <footer>
        AuthCore Identity Management System
        <br>
        A BINZTECH TECHNOLOGIES Project
    </footer>

</main>

</body>
</html>
