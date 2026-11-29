<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/PasswordReset.php';

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

$message = '';
$success = false;

$token = $_GET['token'] ?? '';
$token = is_string($token) ? $token : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = post_string('token');
    $password = post_string('password');
    $confirm = post_string('confirm_password');

    if (!verify_csrf(post_string('csrf_token'))) {

        $message = 'Invalid security token.';

    } elseif ($password !== $confirm) {

        $message = 'Passwords do not match.';

    } elseif (strlen($password) < 12 ||
              strlen($password) > 72) {

        $message = 'Password must be 12–72 bytes.';

    } else {

        $reset = new PasswordReset();

        $success = $reset->reset(
            $token,
            $password
        );

        $message = $success
            ? 'Password updated successfully.'
            : 'Invalid or expired recovery link.';

        if ($success) {
            $_SESSION = [];
            session_regenerate_id(true);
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

    <title>Reset Password | AuthCore</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<main class="auth-container">

    <div class="brand">AUTHCORE<span>.</span></div>

    <div class="subtitle">ACCOUNT RECOVERY</div>

    <h1>Reset your password</h1>

    <p class="description">
        Create a new password for your account.
    </p>

    <?php if ($message !== ''): ?>

        <div class="message <?= $success ? 'success' : 'error' ?>"
             role="status">

            <?= escape($message) ?>

        </div>

    <?php endif; ?>

    <?php if (!$success): ?>

        <form method="POST" action="reset-password.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrf_token()) ?>">

            <input type="hidden"
                   name="token"
                   value="<?= escape($token) ?>">

            <label for="password">New Password</label>

            <input type="password"
                   id="password"
                   name="password"
                   minlength="12"
                   autocomplete="new-password"
                   placeholder="Enter your new password"
                   required>

            <label for="confirm">Confirm Password</label>

            <input type="password"
                   id="confirm"
                   name="confirm_password"
                   autocomplete="new-password"
                   placeholder="Repeat your new password"
                   required>

            <button type="submit">
                Reset Password
            </button>

        </form>

    <?php endif; ?>

    <p class="auth-link">
        <a href="login.php">Return to Sign In</a>
    </p>

    <footer>
        AuthCore Identity Management System
        <br>
        BINZTECH TECHNOLOGIES
    </footer>

</main>

</body>
</html>
