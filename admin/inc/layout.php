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

/**
 * Article form shared by "Add news" and "Edit news".
 * $row: the article being edited (null when adding). $old: values typed before a validation error.
 */
function admin_news_form(?array $row, array $old, ?string $error): void
{
    $editing = $row !== null;
    $title = $old['title'] ?? ($row['title'] ?? '');
    $description = $old['description'] ?? ($row['description'] ?? '');
    $bad = fn (string $field) => $error === $field ? ' aria-invalid="true" aria-describedby="err-' . $field . '"' : '';
    $messages = [
        'title' => 'Please enter a title.',
        'description' => 'Please write the article text.',
        'images' => $editing
            ? 'That file is not a valid image. Use a JPG, PNG, GIF or WEBP of up to 2 MB, or leave the field empty to keep the current image.'
            : 'Please choose a cover image: a JPG, PNG, GIF or WEBP of up to 2 MB.',
    ];
    ?>
<form class="editor" action="process/<?php echo $editing ? 'edit_news.php' : 'adding_news.php'; ?>" method="post" enctype="multipart/form-data" id="form_geje">
  <input type="hidden" name="token" value="<?php echo e($_SESSION['csrf']); ?>">
  <?php if ($editing) { ?><input type="hidden" name="id_news" value="<?php echo (int) $row['id_news']; ?>"><?php } ?>
  <div class="editor-main card card-pad">
    <?php if ($error && isset($messages[$error])) { alert('error', 'The article was not saved. ' . $messages[$error]); } ?>
    <div class="form-grid">
      <div class="field">
        <label for="title">Title <span class="req" aria-hidden="true">*</span></label>
        <input id="title" type="text" name="title" required maxlength="255" value="<?php echo e($title); ?>"<?php echo $bad('title'); ?>>
        <?php if ($error === 'title') { ?><p class="field-error" id="err-title"><?php echo e($messages['title']); ?></p><?php } ?>
      </div>
      <div class="field">
        <label for="description">Article text <span class="req" aria-hidden="true">*</span></label>
        <textarea id="description" name="description" rows="16" required<?php echo $bad('description'); ?>><?php echo e($description); ?></textarea>
        <?php if ($error === 'description') { ?><p class="field-error" id="err-description"><?php echo e($messages['description']); ?></p><?php } ?>
        <p class="hint">Plain text. Leave an empty line between paragraphs.</p>
      </div>
    </div>
  </div>
  <aside class="editor-side">
    <div class="card card-pad">
      <h2 class="side-title">Cover image<?php if (!$editing) { ?> <span class="req" aria-hidden="true">*</span><?php } ?></h2>
      <div class="field file-drop file-drop-stack">
        <span class="preview preview-wide"><?php
          if ($editing) {
              echo '<img src="../news_images/' . e($row['images']) . '" alt="Current cover image">';
          } else {
              echo icon('image');
          }
        ?></span>
        <label class="visually-hidden" for="images"><?php echo $editing ? 'Replace the cover image (optional)' : 'Cover image'; ?></label>
        <input id="images" type="file" name="images" accept="image/jpeg,image/png,image/gif,image/webp"<?php echo $editing ? '' : ' required'; ?> aria-describedby="images-hint<?php echo $error === 'images' ? ' err-images' : ''; ?>"<?php echo $error === 'images' ? ' aria-invalid="true"' : ''; ?>>
      </div>
      <p class="hint" id="images-hint"><?php echo $editing ? 'Optional: choose a new file to replace the current image.' : 'Required.'; ?> JPG, PNG, GIF or WEBP, up to 2 MB. Landscape images look best.</p>
      <?php if ($error === 'images') { ?><p class="field-error" id="err-images"><?php echo e($messages['images']); ?></p><?php } ?>
    </div>
    <div class="card card-pad editor-actions">
      <button type="submit" class="btn btn-primary btn-block"><?php echo icon('check'); ?> <?php echo $editing ? 'Save changes' : 'Publish article'; ?></button>
      <a class="btn btn-block" href="news_admin.php">Cancel</a>
      <?php if ($editing) { ?>
      <p class="hint">Published <?php echo e(nice_date($row['createdate'])); ?> &middot; <a href="../news_detail.php?id_news=<?php echo (int) $row['id_news']; ?>">View on site <?php echo icon('external'); ?></a></p>
      <?php } ?>
    </div>
  </aside>
</form>
    <?php
}
