<?php
include_once __DIR__ . '/inc/auth.php';
include_once __DIR__ . '/inc/layout.php';

$old = $_SESSION['news_old'] ?? [];
unset($_SESSION['news_old']);
$error = isset($_GET['error']) ? (string) $_GET['error'] : null;

admin_start('Add news', 'add');
?>
<header class="admin-page-head">
  <div>
    <ol class="crumbs crumbs-light"><li><a href="news_admin.php">News</a></li><li aria-current="page">Add news</li></ol>
    <h1>Add news</h1>
    <p>Write a new article. It appears at the top of the public News page as soon as you publish it.</p>
  </div>
</header>
<?php admin_news_form(null, $old, $error); ?>
<?php admin_end();
