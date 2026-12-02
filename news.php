<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

$view = 6;
$total_data = (int) $koneksi->query('SELECT COUNT(*) FROM news_tbl')->fetch_row()[0];
$total_page = max(1, (int) ceil($total_data / $view));
$page_aktif = max(1, (int) ($_GET['page'] ?? 1));
$awaldata = ($page_aktif - 1) * $view;

$stmt = $koneksi->prepare(
    'SELECT n.*, (SELECT COUNT(*) FROM news_comment_tbl c WHERE c.id_news = n.id_news) AS comments
     FROM news_tbl n ORDER BY n.createdate DESC, n.id_news DESC LIMIT ?, ?'
);
$stmt->bind_param('ii', $awaldata, $view);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

page_start('News', 'news', ['description' => 'News and articles from Progress Business Company.']);
?>
<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Newsroom</p>
    <h1>News &amp; insights</h1>
    <p>Stories from the market, our clients and the team. Members can join the discussion under every article.</p>
  </div>
</section>
<section class="section-tight">
  <div class="container">
    <div class="toolbar">
      <?php search_form('search_news.php', 'Search articles by title', '', 'Search news'); ?>
      <p class="result-note"><?php echo $total_data; ?> article<?php echo $total_data === 1 ? '' : 's'; ?> · page <?php echo $page_aktif; ?> of <?php echo $total_page; ?></p>
    </div>
    <?php if ($rows) { ?>
      <div class="news-grid<?php echo $page_aktif === 1 ? ' has-featured' : ''; ?>">
        <?php foreach ($rows as $row) { news_card($row); } ?>
      </div>
    <?php } elseif ($total_data === 0) {
        empty_state('No news yet', 'New articles will appear here as soon as they are published.', 'news');
    } else {
        empty_state('This page is empty', 'There are no articles on this page. Go back to the first page to see the latest news.', 'news', url('news.php'), 'Latest news');
    } ?>
    <?php pagination($page_aktif, $total_page, fn ($i) => url('news.php?page=' . $i), 'News pages'); ?>
  </div>
</section>
<?php page_end();
