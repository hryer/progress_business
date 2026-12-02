<?php
/*
 * Public site layout: page_start() prints <head>, the skip link and the site header;
 * page_end() prints the footer and closes the document.
 */
include_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/icons.php';
include_once __DIR__ . '/ui.php';

const PB_NAV = [
    'home' => ['index.php', 'Home'],
    'news' => ['news.php', 'News'],
    'products' => ['products.php', 'Products'],
    'gallery' => ['gallery.php', 'Gallery'],
    'contact' => ['contact.php', 'Contact'],
];

/** The logged-in member's row (username, photo), cached per request. */
function current_member(): ?array
{
    global $koneksi;
    static $member = false;
    if ($member !== false) {
        return $member;
    }
    $member = null;
    if (isset($_SESSION['username'])) {
        $stmt = $koneksi->prepare('SELECT username, email, photo_member FROM user_tbl WHERE username = ?');
        $stmt->bind_param('s', $_SESSION['username']);
        $stmt->execute();
        $member = $stmt->get_result()->fetch_assoc() ?: ['username' => $_SESSION['username'], 'email' => '', 'photo_member' => ''];
    }
    return $member;
}

function member_photo_url(?string $photo): string
{
    return url('photo_member/' . ($photo !== null && $photo !== '' ? $photo : 'profile-4.jpg'));
}

function page_start(string $title, string $active = '', array $opts = []): void
{
    $member = current_member();
    $description = $opts['description'] ?? 'Progress Business Company: business planning, strategy, analytics and growth services for small and medium businesses.';
    $here = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php') . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING']);
    ?>
<!doctype html>
<html lang="en" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($title); ?> · Progress Business</title>
<meta name="description" content="<?php echo e($description); ?>">
<meta name="theme-color" content="#0d2620">
<link rel="icon" href="<?php echo e(url('assets/favicon.svg')); ?>" type="image/svg+xml">
<link rel="preload" href="<?php echo e(url('assets/fonts/inter-latin-wght.woff2')); ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo e(url('assets/fonts/fraunces-latin-wght.woff2')); ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?php echo e(url('assets/css/app.css')); ?>">
<script>document.documentElement.classList.replace('no-js', 'js');</script>
<script src="<?php echo e(url('assets/js/app.js')); ?>" defer></script>
</head>
<body class="<?php echo e($opts['bodyClass'] ?? ''); ?>">
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="site-header">
  <div class="container">
    <a class="brand" href="<?php echo e(url('index.php')); ?>" aria-label="Progress Business Company, home">
      <?php echo brand_mark(); ?>
      <span class="brand-text"><span class="brand-name">Progress</span><span class="brand-sub">Business Company</span></span>
    </a>
    <button class="btn btn-icon nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false">
      <span class="icon-open"><?php echo icon('menu'); ?></span><span class="icon-close"><?php echo icon('x'); ?></span>
      <span class="visually-hidden">Menu</span>
    </button>
    <nav class="site-nav" id="site-nav" aria-label="Main">
      <ul class="nav-list">
        <?php foreach (PB_NAV as $key => [$href, $label]) { ?>
        <li><a href="<?php echo e(url($href)); ?>"<?php echo $key === $active ? ' aria-current="page"' : ''; ?>><?php echo e($label); ?></a></li>
        <?php } ?>
      </ul>
      <div class="nav-account">
        <?php if ($member) { ?>
          <span class="hello"><img class="avatar" src="<?php echo e(member_photo_url($member['photo_member'])); ?>" alt="" width="32" height="32">
            <span>Hi, <strong><?php echo e($member['username']); ?></strong></span></span>
          <a class="btn btn-sm btn-outline-light" href="<?php echo e(url('process/logout_submit.php')); ?>"><?php echo icon('log-out'); ?> Log out</a>
        <?php } else { ?>
          <a class="btn btn-sm btn-outline-light" href="<?php echo e(url('login.php' . (preg_match('~^(login|register|index)\.php~', $here) ? '' : '?next=' . rawurlencode(safe_next($here))))); ?>"><?php echo icon('log-in'); ?> Log in</a>
          <a class="btn btn-sm btn-lime" href="<?php echo e(url('register.php')); ?>">Join as member</a>
        <?php } ?>
      </div>
    </nav>
  </div>
</header>
<main id="main" tabindex="-1">
    <?php
    if (($opts['flash'] ?? true) && ($flash = take_flash())) {
        echo '<div class="container flash-bar">';
        alert($flash['type'], $flash['message']);
        echo '</div>';
    }
}

function page_end(): void
{
    ?>
</main>
<footer class="site-footer">
  <div class="container">
    <div>
      <a class="brand" href="<?php echo e(url('index.php')); ?>">
        <?php echo brand_mark(); ?>
        <span class="brand-text"><span class="brand-name">Progress</span><span class="brand-sub">Business Company</span></span>
      </a>
      <p>Planning, strategy and analytics for small and medium businesses that want steady, measurable growth.</p>
    </div>
    <div>
      <h2>Explore</h2>
      <ul>
        <?php foreach (PB_NAV as [$href, $label]) { ?>
        <li><a href="<?php echo e(url($href)); ?>"><?php echo e($label); ?></a></li>
        <?php } ?>
      </ul>
    </div>
    <div>
      <h2>Get in touch</h2>
      <ul>
        <li>San Diego, USA</li>
        <li><a href="tel:+3545635600">+354 563 5600</a></li>
        <li><a href="mailto:yourcompany@info.com">yourcompany@info.com</a></li>
        <li><a href="<?php echo e(url('admin/index.php')); ?>">Admin panel</a></li>
      </ul>
    </div>
    <div class="legal">
      <p>&copy; <?php echo date('Y'); ?> Progress Business Company. All rights reserved.</p>
      <p>Demo site, data resets nightly.</p>
    </div>
  </div>
</footer>
</body>
</html>
    <?php
}

/** Card used by the news list, search and home page. */
function news_card(array $row, string $heading = 'h2'): void
{
    $href = url('news_detail.php?id_news=' . (int) $row['id_news']);
    ?>
  <article class="card news-card">
    <div class="thumb"><img src="<?php echo e(url('news_images/' . $row['images'])); ?>" alt="" loading="lazy" width="400" height="250"></div>
    <div class="body">
      <div class="meta"><span><?php echo icon('calendar'); ?><time datetime="<?php echo e(date('c', strtotime($row['createdate']))); ?>"><?php echo e(nice_date($row['createdate'])); ?></time></span>
        <?php if (isset($row['comments'])) { ?><span><?php echo icon('message'); ?><?php echo (int) $row['comments']; ?> comment<?php echo (int) $row['comments'] === 1 ? '' : 's'; ?></span><?php } ?></div>
      <<?php echo $heading; ?>><a href="<?php echo e($href); ?>"><?php echo e($row['title']); ?></a></<?php echo $heading; ?>>
      <p><?php echo excerpt(trim($row['description']), 170); ?>&hellip;</p>
      <span class="read" aria-hidden="true">Read article <?php echo icon('arrow-right'); ?></span>
    </div>
  </article>
    <?php
}

/** Card used by the products list and search. */
function product_card(array $row): void
{
    $img = url('product/' . $row['gambar_product']);
    ?>
  <article class="card product-card">
    <a class="media" href="<?php echo e($img); ?>" data-lightbox="products" data-title="<?php echo e($row['name_product']); ?>">
      <span class="num" aria-hidden="true"><?php echo str_pad((string) (int) $row['id_product'], 2, '0', STR_PAD_LEFT); ?></span>
      <img src="<?php echo e($img); ?>" alt="<?php echo e($row['name_product']); ?>" loading="lazy" width="320" height="240">
      <span class="zoom"><?php echo icon('zoom'); ?><span class="visually-hidden">Enlarge image of <?php echo e($row['name_product']); ?></span></span>
    </a>
    <div class="body">
      <h2><?php echo e($row['name_product']); ?></h2>
      <p><?php echo excerpt(trim($row['description_product']), 120); ?>&hellip;</p>
      <div class="actions">
        <a class="btn btn-sm btn-dark" href="<?php echo e(url('product_detail.php?id_product=' . (int) $row['id_product'])); ?>">View details<span class="visually-hidden"> of <?php echo e($row['name_product']); ?></span> <?php echo icon('arrow-right'); ?></a>
      </div>
    </div>
  </article>
    <?php
}

/** Search form shared by news and products. */
function search_form(string $action, string $placeholder, string $value, string $label): void
{
    ?>
  <form class="search" action="<?php echo e(url($action)); ?>" method="get" role="search">
    <?php echo icon('search'); ?>
    <label class="visually-hidden" for="search-input"><?php echo e($label); ?></label>
    <input id="search-input" type="search" name="search" placeholder="<?php echo e($placeholder); ?>" value="<?php echo e($value); ?>">
    <button class="btn btn-sm btn-primary" type="submit">Search</button>
  </form>
    <?php
}
