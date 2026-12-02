<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

$search = trim((string) ($_GET['search'] ?? ''));
$like = '%' . addcslashes($search, '%_\\') . '%';
$stmt = $koneksi->prepare(
    'SELECT n.*, (SELECT COUNT(*) FROM news_comment_tbl c WHERE c.id_news = n.id_news) AS comments
     FROM news_tbl n WHERE n.title LIKE ? ORDER BY n.createdate DESC, n.id_news DESC'
);
$stmt->bind_param('s', $like);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

page_start($search === '' ? 'Search news' : 'Search: ' . $search, 'news');
?>
<section class="page-hero">
  <div class="container">
    <ol class="crumbs"><li><a href="<?php echo e(url('news.php')); ?>">News</a></li><li aria-current="page">Search</li></ol>
    <h1><?php echo $search === '' ? 'Search news' : 'Results for &ldquo;' . e($search) . '&rdquo;'; ?></h1>
    <p>Searches article titles.</p>
  </div>
</section>
<section class="section-tight">
  <div class="container">
    <div class="toolbar">
      <?php search_form('search_news.php', 'Search articles by title', $search, 'Search news'); ?>
      <p class="result-note" role="status"><?php echo count($rows); ?> result<?php echo count($rows) === 1 ? '' : 's'; ?></p>
    </div>
    <?php if ($rows) { ?>
      <div class="news-grid">
        <?php foreach ($rows as $row) { news_card($row); } ?>
      </div>
    <?php } else {
        empty_state('No news found for “' . $search . '”', 'Try a shorter or different word, or browse all articles.', 'search', url('news.php'), 'Browse all news');
    } ?>
  </div>
</section>
<?php page_end();
