<?php
/* Admin panel layout: sidebar shell for signed-in admins, plus shared helpers. */
include_once __DIR__ . '/../../config/config.php';
include_once __DIR__ . '/../../inc/ui.php';

function admin_head(string $title, string $bodyClass = ''): void
{
    ?>
<!doctype html>
<html lang="en" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?php echo e($title); ?> · Progress Business Admin</title>
<meta name="theme-color" content="#0d2620">
<link rel="icon" href="<?php echo e(url('assets/favicon.svg')); ?>" type="image/svg+xml">
<link rel="preload" href="<?php echo e(url('assets/fonts/inter-latin-wght.woff2')); ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?php echo e(url('assets/css/app.css')); ?>">
<link rel="stylesheet" href="<?php echo e(url('assets/css/admin.css')); ?>">
<script>document.documentElement.classList.replace('no-js', 'js');</script>
<script src="<?php echo e(url('assets/js/app.js')); ?>" defer></script>
</head>
<body class="admin <?php echo e($bodyClass); ?>">
<a class="skip-link" href="#main">Skip to content</a>
    <?php
}

function admin_start(string $title, string $active = 'news'): void
{
    admin_head($title);
    $nav = [
        'news' => ['admin/news_admin.php', 'News', 'news'],
        'add' => ['admin/form_add_news.php', 'Add news', 'plus'],
    ];
    ?>
<div class="admin-shell" data-nav-host>
  <aside class="admin-side">
    <div class="admin-side-top">
      <a class="brand" href="<?php echo e(url('admin/news_admin.php')); ?>">
        <?php echo brand_mark(); ?>
        <span class="brand-text"><span class="brand-name">Progress</span><span class="brand-sub">Admin panel</span></span>
      </a>
      <button class="btn btn-icon nav-toggle" type="button" aria-controls="admin-nav" aria-expanded="false">
        <span class="icon-open"><?php echo icon('menu'); ?></span><span class="icon-close"><?php echo icon('x'); ?></span>
        <span class="visually-hidden">Menu</span>
      </button>
    </div>
    <nav class="admin-nav" id="admin-nav" aria-label="Admin">
      <p class="admin-nav-label">Content</p>
      <ul>
        <?php foreach ($nav as $key => [$href, $label, $ico]) { ?>
        <li><a href="<?php echo e(url($href)); ?>"<?php echo $key === $active ? ' aria-current="page"' : ''; ?>><?php echo icon($ico); ?> <?php echo e($label); ?></a></li>
        <?php } ?>
      </ul>
      <p class="admin-nav-label">Site</p>
      <ul>
        <li><a href="<?php echo e(url('index.php')); ?>"><?php echo icon('external'); ?> View website</a></li>
        <li><a href="<?php echo e(url('admin/process/logout_admin.php')); ?>"><?php echo icon('log-out'); ?> Log out</a></li>
      </ul>
      <div class="admin-user">
        <span class="admin-avatar" aria-hidden="true"><?php echo e(strtoupper(mb_substr($_SESSION['admin'], 0, 1))); ?></span>
        <span><strong><?php echo e($_SESSION['admin']); ?></strong><small>Administrator</small></span>
      </div>
    </nav>
  </aside>
  <main class="admin-main" id="main" tabindex="-1">
    <?php
    if ($flash = take_flash()) {
        alert($flash['type'], $flash['message']);
    }
}

function admin_end(): void
{
    ?>
  </main>
</div>
<dialog class="confirm-dialog" id="confirm-dialog" aria-labelledby="confirm-title">
  <form method="dialog">
    <span class="confirm-icon"><?php echo icon('trash'); ?></span>
    <h2 id="confirm-title">Delete this news?</h2>
    <p data-confirm-text>This cannot be undone.</p>
    <div class="confirm-actions">
      <button class="btn" value="cancel" autofocus>Cancel</button>
      <button class="btn btn-danger" value="confirm"><?php echo icon('trash'); ?> Delete</button>
    </div>
  </form>
</dialog>
</body>
</html>
    <?php
}
