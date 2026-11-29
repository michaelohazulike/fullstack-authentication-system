<?php

declare(strict_types=1);

require_once __DIR__ . '/../middleware/admin.php';
require_once __DIR__ . '/../src/UserManager.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);
    exit('Method not allowed.');
}

if (!verify_csrf(post_string('csrf_token'))) {

    http_response_code(403);
    exit('Invalid security token.');
}

$userId = filter_var(
    post_string('user_id'),
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$status = post_string('status');

if ($userId === false ||
    !in_array($status, ['active', 'suspended'], true)) {

    http_response_code(400);
    exit('Invalid account management request.');
}

$manager = new UserManager();

$success = $manager->changeStatus(
    (int) $admin['id'],
    $userId,
    $status
);

$_SESSION['admin_flash'] = [
    'success' => $success,
    'message' => $success
        ? 'Account status updated successfully.'
        : 'Unable to update this account.'
];

header('Location: admin.php', true, 303);
exit;
