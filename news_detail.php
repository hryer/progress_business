<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

$id_news = (int) ($_GET['id_news'] ?? 0);
$stmt = $koneksi->prepare('SELECT * FROM news_tbl WHERE id_news = ?');
$stmt->bind_param('i', $id_news);
$stmt->execute();
$rownews = $stmt->get_result()->fetch_assoc();

if (!$rownews) {
    http_response_code(404);
    page_start('News not found', 'news');
    echo '<section class="section"><div class="container">';
    empty_state('News not found', 'The article you are looking for does not exist or has been removed.', 'news', url('news.php'), 'Back to news', 'h1');
    echo '</div></section>';
    page_end();
    exit;
}

$stmt = $koneksi->prepare('SELECT * FROM news_comment_tbl WHERE id_news = ? ORDER BY createdate, id_comment');
$stmt->bind_param('i', $id_news);
$stmt->execute();
$comments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $koneksi->prepare('SELECT id_news, title, images, createdate FROM news_tbl WHERE id_news <> ? ORDER BY createdate DESC, id_news DESC LIMIT 4');
$stmt->bind_param('i', $id_news);
$stmt->execute();
$more = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$member = current_member();
$flash = take_flash();
$paragraphs = preg_split('/\R\s*\R/', trim($rownews['description']));

page_start($rownews['title'], 'news', ['flash' => false, 'description' => mb_substr(trim($rownews['description']), 0, 150, 'UTF-8')]);
?>
<section class="page-hero">
  <div class="container">
    <ol class="crumbs"><li><a href="<?php echo e(url('news.php')); ?>">News</a></li><li aria-current="page">Article</li></ol>
    <h1><?php echo e($rownews['title']); ?></h1>
    <div class="meta">
      <span><?php echo icon('calendar'); ?><time datetime="<?php echo e(date('c', strtotime($rownews['createdate']))); ?>"><?php echo e(nice_date($rownews['createdate'])); ?></time></span>
      <span><?php echo icon('message'); ?><a href="#comments"><?php echo count($comments); ?> comment<?php echo count($comments) === 1 ? '' : 's'; ?></a></span>
    </div>
  </div>
</section>
<section class="section-tight">
  <div class="container article-layout">
    <div>
      <article class="card article">
        <figure><img src="<?php echo e(url('news_images/' . $rownews['images'])); ?>" alt="" width="800" height="480"></figure>
        <div class="article-body">
          <?php foreach ($paragraphs as $p) { ?>
            <p><?php echo nl2br(e(trim($p))); ?></p>
          <?php } ?>
        </div>
      </article>

      <section class="comments" id="comments" aria-labelledby="comments-title">
        <h2 id="comments-title">Comments <span class="badge"><?php echo count($comments); ?></span></h2>
        <?php if ($flash) { alert($flash['type'], $flash['message']); } ?>

        <?php if ($member) { ?>
        <form class="card card-pad comment-form" action="<?php echo e(url('process/adding_comment.php')); ?>" method="post">
          <input type="hidden" name="id_news" value="<?php echo $id_news; ?>">
          <input type="hidden" name="token" value="<?php echo e(csrf_token()); ?>">
          <div class="form-grid cols-2">
            <div class="field">
              <label for="c-username">Posting as</label>
              <input id="c-username" type="text" name="username" readonly value="<?php echo e($member['username']); ?>">
            </div>
            <div class="field">
              <label for="c-email">Email</label>
              <input id="c-email" type="email" name="email" readonly value="<?php echo e($member['email']); ?>">
            </div>
            <div class="field span-2">
              <label for="c-comment">Your comment <span class="req" aria-hidden="true">*</span></label>
              <textarea id="c-comment" name="comment" required maxlength="2000" placeholder="Share your thoughts on this article"></textarea>
              <p class="hint">Up to 2000 characters. Your name and photo come from your member profile.</p>
            </div>
            <div class="span-2 form-actions">
              <button class="btn btn-primary" type="submit"><?php echo icon('message'); ?> Post comment</button>
            </div>
          </div>
        </form>
        <?php } else { ?>
        <div class="card card-pad login-prompt">
          <p><strong>Join the discussion.</strong> <span class="muted">Log in as a member to leave a comment.</span></p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="<?php echo e(url('login.php?next=' . rawurlencode('news_detail.php?id_news=' . $id_news))); ?>"><?php echo icon('log-in'); ?> Log in to comment</a>
            <a class="btn" href="<?php echo e(url('register.php')); ?>">Register</a>
          </div>
        </div>
        <?php } ?>

        <?php if ($comments) { ?>
        <ol class="comment-list">
          <?php foreach ($comments as $c) { ?>
          <li class="card comment">
            <img src="<?php echo e(member_photo_url($c['photo_member'])); ?>" alt="" width="48" height="48" loading="lazy">
            <div>
              <header><strong><?php echo e($c['username']); ?></strong>
                <time datetime="<?php echo e(date('c', strtotime($c['createdate']))); ?>"><?php echo e(nice_date($c['createdate']) . ', ' . date('H:i', strtotime($c['createdate']))); ?></time></header>
              <p><?php echo nl2br(e($c['comment'])); ?></p>
            </div>
          </li>
          <?php } ?>
        </ol>
        <?php } else {
            empty_state('No comments yet', 'Be the first to share what you think about this article.', 'message', '', '', 'h3');
        } ?>
      </section>
    </div>

    <aside class="aside-stack" aria-label="More news">
      <div class="card card-pad">
        <h2 class="aside-title">More news</h2>
        <ul class="aside-list">
          <?php foreach ($more as $m) { ?>
          <li><a href="<?php echo e(url('news_detail.php?id_news=' . (int) $m['id_news'])); ?>">
            <img src="<?php echo e(url('news_images/' . $m['images'])); ?>" alt="" width="64" height="52" loading="lazy">
            <span><b><?php echo e($m['title']); ?></b><small><?php echo e(nice_date($m['createdate'])); ?></small></span></a></li>
          <?php } ?>
        </ul>
      </div>
      <a class="btn btn-block" href="<?php echo e(url('news.php')); ?>"><?php echo icon('arrow-left'); ?> Back to all news</a>
    </aside>
  </div>
</section>
<?php page_end();
