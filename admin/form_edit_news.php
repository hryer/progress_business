<?php
include_once __DIR__ . '/inc/auth.php';
include_once __DIR__ . '/inc/layout.php';

$id_news = (int) ($_GET['id_news'] ?? 0);
$stmt = $koneksi->prepare('SELECT * FROM news_tbl WHERE id_news = ?');
$stmt->bind_param('i', $id_news);
$stmt->execute();
$rownews = $stmt->get_result()->fetch_assoc();
if (!$rownews) {
    flash('error', 'That article does not exist any more.');
    redirect('admin/news_admin.php');
}

$old = $_SESSION['news_old'] ?? [];
unset($_SESSION['news_old']);
$error = isset($_GET['error']) ? (string) $_GET['error'] : null;

admin_start('Edit news', 'news');
?>
<header class="admin-page-head">
  <div>
    <ol class="crumbs crumbs-light"><li><a href="news_admin.php">News</a></li><li aria-current="page">Edit #<?php echo $id_news; ?></li></ol>
    <h1>Edit news</h1>
    <p>Change the title, text or cover image of this article.</p>
  </div>
</header>
<?php admin_news_form($rownews, $old, $error); ?>
<?php admin_end();
