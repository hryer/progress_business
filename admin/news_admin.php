<?php
include_once __DIR__ . '/inc/auth.php';
include_once __DIR__ . '/inc/layout.php';

$view = 5;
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

$stats = $koneksi->query(
    'SELECT (SELECT COUNT(*) FROM news_comment_tbl) AS comments, (SELECT COUNT(*) FROM user_tbl) AS members, (SELECT COUNT(*) FROM product_tbl) AS products'
)->fetch_assoc();

admin_start('News', 'news');
?>
<header class="admin-page-head">
  <div>
    <p class="eyebrow">Content</p>
    <h1>News</h1>
    <p>Write, edit and remove the articles shown on the public News page.</p>
  </div>
  <a class="btn btn-dark" href="form_add_news.php"><?php echo icon('plus'); ?> Add News</a>
</header>

<ul class="stat-grid" aria-label="Site totals">
  <li class="card stat"><span class="stat-icon"><?php echo icon('news'); ?></span><span><b><?php echo $total_data; ?></b><small>Articles</small></span></li>
  <li class="card stat"><span class="stat-icon"><?php echo icon('message'); ?></span><span><b><?php echo (int) $stats['comments']; ?></b><small>Comments</small></span></li>
  <li class="card stat"><span class="stat-icon"><?php echo icon('users'); ?></span><span><b><?php echo (int) $stats['members']; ?></b><small>Members</small></span></li>
  <li class="card stat"><span class="stat-icon"><?php echo icon('box'); ?></span><span><b><?php echo (int) $stats['products']; ?></b><small>Products</small></span></li>
</ul>

<section class="card table-card" aria-labelledby="table-title">
  <div class="table-card-head">
    <h2 id="table-title">All articles <span class="badge"><?php echo $total_data; ?></span></h2>
    <p class="muted">Newest first</p>
  </div>
  <?php if ($rows) { ?>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th scope="col">Article</th>
          <th scope="col" class="col-synopsis">Synopsis</th>
          <th scope="col" class="col-num">Comments</th>
          <th scope="col"><span class="visually-hidden">Actions</span></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $rownews) { $id = (int) $rownews['id_news']; ?>
        <tr>
          <td data-label="Article">
            <div class="cell-article">
              <img src="../news_images/<?php echo e($rownews['images']); ?>" alt="" width="72" height="56" loading="lazy">
              <div>
                <strong><?php echo e($rownews['title']); ?></strong>
                <small>#<?php echo $id; ?> · <?php echo e(nice_date($rownews['createdate'])); ?>, <?php echo e(date('H:i', strtotime($rownews['createdate']))); ?><span class="cell-comments"> · <?php echo (int) $rownews['comments']; ?> comment<?php echo (int) $rownews['comments'] === 1 ? '' : 's'; ?></span></small>
              </div>
            </div>
          </td>
          <td class="col-synopsis" data-label="Synopsis"><?php echo excerpt(trim($rownews['description']), 110); ?>&hellip;</td>
          <td class="col-num" data-label="Comments"><?php echo (int) $rownews['comments']; ?></td>
          <td class="col-actions">
            <div class="row-actions">
              <a class="btn btn-sm" href="form_edit_news.php?id_news=<?php echo $id; ?>"><?php echo icon('edit'); ?> Edit<span class="visually-hidden"> <?php echo e($rownews['title']); ?></span></a>
              <a class="btn btn-sm btn-icon" href="../news_detail.php?id_news=<?php echo $id; ?>" title="View on site and see comments"><?php echo icon('eye'); ?><span class="visually-hidden">View <?php echo e($rownews['title']); ?> on the site</span></a>
              <form action="process/delete_news.php" method="post" data-confirm="&ldquo;<?php echo e($rownews['title']); ?>&rdquo; and its comments will be deleted. This cannot be undone.">
                <input type="hidden" name="id_news" value="<?php echo $id; ?>">
                <input type="hidden" name="token" value="<?php echo e($_SESSION['csrf']); ?>">
                <button type="submit" class="btn btn-sm btn-icon btn-danger-ghost" title="Delete"><?php echo icon('trash'); ?><span class="visually-hidden">Delete <?php echo e($rownews['title']); ?></span></button>
              </form>
            </div>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <div class="table-foot">
    <p class="muted">Showing <?php echo $awaldata + 1; ?>&ndash;<?php echo $awaldata + count($rows); ?> of <?php echo $total_data; ?></p>
    <?php
      pagination($page_aktif, $total_page, fn ($i) => '?page=' . $i, 'Article pages');
    ?>
  </div>
  <?php } else { ?>
  <div class="table-empty">
    <span class="empty-icon"><?php echo icon('news'); ?></span>
    <h2><?php echo $total_data === 0 ? 'No articles yet' : 'This page is empty'; ?></h2>
    <p class="muted"><?php echo $total_data === 0 ? 'Write the first article and it will appear on the public News page.' : 'There are no articles on this page.'; ?></p>
    <a class="btn btn-primary" href="<?php echo $total_data === 0 ? 'form_add_news.php' : 'news_admin.php'; ?>"><?php echo $total_data === 0 ? 'Add the first article' : 'Back to page 1'; ?></a>
  </div>
  <?php } ?>
</section>
<?php admin_end();
