<?php

declare(strict_types=1);

require_once __DIR__ . '/../middleware/auth.php';

$user = require_auth();

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | AuthCore</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="dashboard-body">

<main class="dashboard-container">

    <header class="dashboard-header">

        <div>
            <div class="brand">AUTHCORE<span>.</span></div>
            <div class="subtitle">IDENTITY MANAGEMENT</div>
        </div>

        <form method="POST" action="logout.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrf_token()) ?>">

            <button class="logout-button" type="submit">
                Sign Out
            </button>

        </form>

    </header>

    <section class="welcome-panel">

        <span class="status-pill">
            AUTHENTICATED SESSION
        </span>

        <h1>Welcome, <?= escape($user['name']) ?></h1>

        <p class="description">
            Manage your identity and account information.
        </p>
<?php if ($user['role'] === 'admin'): ?>

    <a class="admin-link" href="admin.php">
        Open Administration Console
    </a>

<?php endif; ?>

    </section>

    <div class="dashboard-grid">

        <section class="dashboard-card">
            <p>Account Status</p>
            <h2 class="active-text">
                <?= escape(ucfirst($user['status'])) ?>
            </h2>
        </section>

        <section class="dashboard-card">
            <p>Access Level</p>
            <h2><?= escape(ucfirst($user['role'])) ?></h2>
        </section>

        <section class="dashboard-card">
            <p>Authentication</p>
            <h2>Signed In</h2>
        </section>

    </div>

    <section class="dashboard-card profile-card">

        <h2>Account Information</h2>

        <div class="profile-row">
            <span>Full name</span>
            <strong><?= escape($user['name']) ?></strong>
        </div>

        <div class="profile-row">
            <span>Email address</span>
            <strong><?= escape($user['email']) ?></strong>
        </div>

        <div class="profile-row">
            <span>Account ID</span>
            <strong>#<?= (int) $user['id'] ?></strong>
        </div>

        <div class="profile-row">
            <span>Member since</span>
            <strong><?= escape($user['created_at']) ?></strong>
        </div>

        <div class="profile-row">
            <span>Last login</span>
            <strong>
                <?= escape($user['last_login_at'] ?? 'Unavailable') ?>
            </strong>
        </div>

    </section>

    <footer>
        AuthCore v0.2 — BINZTECH TECHNOLOGIES
    </footer>

</main>

</body>
</html>
