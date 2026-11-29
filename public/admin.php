<?php

declare(strict_types=1);

require_once __DIR__ . '/../middleware/admin.php';

$admin = require_admin();
$pdo = database();

// Platform statistics
$totalUsers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$activeUsers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users
     WHERE status = 'active'"
)->fetchColumn();

$totalAdmins = (int) $pdo->query(
    "SELECT COUNT(*) FROM users
     WHERE role = 'admin'"
)->fetchColumn();

$failedAttempts = (int) $pdo->query(
    "SELECT COUNT(*) FROM login_attempts
     WHERE successful = 0
     AND attempted_at >= NOW() - INTERVAL 24 HOUR"
)->fetchColumn();

// Search and filter registered accounts.
$search = $_GET['search'] ?? '';
$filter = $_GET['status'] ?? '';

$search = is_string($search)
    ? mb_substr(trim($search), 0, 100)
    : '';

$filter = is_string($filter) ? $filter : '';

$sql = "SELECT id, name, email, role, status, created_at
        FROM users WHERE 1 = 1";

$params = [];

if ($search !== '') {

    $sql .= " AND (
        LOCATE(:name_search, name) > 0
        OR LOCATE(:email_search, email) > 0
    )";

    $params['name_search'] = $search;
    $params['email_search'] = $search;
}

if (in_array($filter, ['active', 'suspended'], true)) {

    $sql .= " AND status = :status";
    $params['status'] = $filter;

} else {
    $filter = '';
}

$sql .= " ORDER BY id DESC LIMIT 50";

$statement = $pdo->prepare($sql);
$statement->execute($params);

$users = $statement->fetchAll();

// Retrieve administrative notifications.
$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);

// Retrieve recent security activity.
$auditLogs = $pdo->query(
    "SELECT audit_logs.action,
            audit_logs.created_at,
            users.name AS administrator
     FROM audit_logs
     LEFT JOIN users
     ON audit_logs.user_id = users.id
     ORDER BY audit_logs.id DESC
     LIMIT 20"
)->fetchAll();


?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Administrator | AuthCore</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="dashboard-body">

<main class="dashboard-container">

    <header class="dashboard-header">

        <div>
            <div class="brand">AUTHCORE<span>.</span></div>
            <div class="subtitle">
                ADMINISTRATION CONSOLE
            </div>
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
            ADMINISTRATOR ACCESS
        </span>

        <h1>Administration Console</h1>

        <p class="description">
            Welcome, <?= escape($admin['name']) ?>.
            Monitor platform activity and registered accounts.
        </p>

        <a class="admin-link" href="dashboard.php">
            Personal Dashboard
        </a>

    </section>

    <div class="admin-grid">

        <section class="dashboard-card">
            <p>Total Registered Users</p>
            <h2><?= $totalUsers ?></h2>
        </section>

        <section class="dashboard-card">
            <p>Active Accounts</p>
            <h2 class="active-text">
                <?= $activeUsers ?>
            </h2>
        </section>

        <section class="dashboard-card">
            <p>Administrators</p>
            <h2><?= $totalAdmins ?></h2>
        </section>

        <section class="dashboard-card">
            <p>Failed Logins — 24 Hours</p>
            <h2 class="warning-text">
                <?= $failedAttempts ?>
            </h2>
        </section>

    </div>

    <section class="dashboard-card profile-card">

        <h2>Registered Users</h2>

        <p>Manage registered accounts and access permissions.</p>

<?php if ($flash): ?>

    <div class="message <?= $flash['success'] ? 'success' : 'error' ?>"
         role="status">

        <?= escape($flash['message']) ?>

    </div>

<?php endif; ?>

<form method="GET" class="search-form">

    <input type="search"
           name="search"
           maxlength="100"
           aria-label="Search users"
           value="<?= escape($search) ?>"
           placeholder="Search by name or email...">

    <select name="status" aria-label="Account status">

        <option value="">All accounts</option>

        <option value="active"
            <?= $filter === 'active' ? 'selected' : '' ?>>
            Active accounts
        </option>

        <option value="suspended"
            <?= $filter === 'suspended' ? 'selected' : '' ?>>
            Suspended accounts
        </option>

    </select>

    <button type="submit">Search</button>

    <a class="reset-link" href="admin.php">
        Reset
    </a>

</form>


        <div class="table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($users as $user): ?>

                    <tr>

                        <td>
                            #<?= (int) $user['id'] ?>
                        </td>

                        <td>
                            <?= escape($user['name']) ?>
                        </td>

                        <td>
                            <?= escape($user['email']) ?>
                        </td>

                        <td>
                            <span class="role-badge">
                                <?= escape(ucfirst($user['role'])) ?>
                            </span>
                        </td>

                        <td>
                            <span class="account-status <?= $user['status'] === 'active' ? 'is-active' : 'is-suspended' ?>">
                                <?= escape(ucfirst($user['status'])) ?>
                            </span>
                        </td>

                        <td>
                            <?= escape($user['created_at']) ?>
                        </td>
                        <td>

    <?php if ($user['role'] === 'user'): ?>

        <form method="POST"
              action="admin-action.php"
              class="account-action"
              data-action="<?= $user['status'] === 'active'
                  ? 'suspend' : 'activate' ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrf_token()) ?>">

            <input type="hidden"
                   name="user_id"
                   value="<?= (int) $user['id'] ?>">

            <input type="hidden"
                   name="status"
                   value="<?= $user['status'] === 'active'
                       ? 'suspended' : 'active' ?>">

            <?php if ($user['status'] === 'active'): ?>

                <button type="submit" class="suspend-button">
                    Suspend
                </button>

            <?php else: ?>

                <button type="submit" class="activate-button">
                    Activate
                </button>

            <?php endif; ?>

        </form>

    <?php else: ?>

        <span class="protected-text">Protected</span>

    <?php endif; ?>

</td>


                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>
<section class="dashboard-card profile-card">

    <h2>Security Audit Logs</h2>

    <p>Recent administrative account management activity.</p>

    <?php if (empty($auditLogs)): ?>

        <p>No administrative activity recorded yet.</p>

    <?php else: ?>

        <div class="table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Administrator</th>
                        <th>Action</th>
                        <th>Date and Time</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($auditLogs as $log): ?>

                        <tr>

                            <td>
                                <?= escape(
                                    $log['administrator']
                                    ?? 'Deleted account'
                                ) ?>
                            </td>

                            <td>
                                <?= escape($log['action']) ?>
                            </td>

                            <td>
                                <?= escape($log['created_at']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>

    <footer>
        AuthCore v0.3 — BINZTECH TECHNOLOGIES
        <br>
        Administrator Console
    </footer>

</main>
<script src="admin.js" defer></script>
</body>
</html>
