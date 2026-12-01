<?php
/* Admin guard: include at the top of every admin page / action. */
include_once __DIR__ . '/../../config/config.php';

if (empty($_SESSION['admin'])) {
    redirect('admin/index.php?error2');
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

/** Reject state-changing requests that are not POSTs carrying the session token. */
function require_post_token(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !hash_equals($_SESSION['csrf'], (string) ($_POST['token'] ?? ''))) {
        redirect('admin/news_admin.php');
    }
}
