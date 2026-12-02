<?php
include_once __DIR__ . '/../config/config.php';
if (!empty($_SESSION['admin'])) {
    redirect('admin/news_admin.php');
}
include_once __DIR__ . '/inc/layout.php';

$failed = isset($_GET['error1']);
$required = isset($_GET['error2']);
$loggedOut = isset($_GET['logged_out']);

admin_head('Admin log in', 'admin-auth');
?>
<main class="auth-split" id="main" tabindex="-1">
  <section class="auth-split-form">
    <a class="brand brand-dark" href="<?php echo e(url('index.php')); ?>">
      <?php echo brand_mark(); ?>
      <span class="brand-text"><span class="brand-name">Progress</span><span class="brand-sub">Admin panel</span></span>
    </a>
    <div class="auth-split-body">
      <h1>Sign in to the admin panel</h1>
      <p class="sub">Manage the news articles published on the Progress Business website.</p>
      <?php
      if ($failed) {
          alert('error', 'The username or password you entered is incorrect.');
      } elseif ($required) {
          alert('warning', 'Please sign in first to open the admin panel.');
      } elseif ($loggedOut) {
          alert('info', 'You have been signed out.');
      }
      ?>
      <div class="demo-box">
        <span><strong>Demo</strong> admin account: username <code>admin</code>, password <code>admin123</code></span>
        <button class="btn btn-sm" type="button" id="demo_fill" data-fill='{"#login":"admin","#pass":"admin123"}'>Fill login form</button>
      </div>
      <form action="process/login_admin.php" method="post" id="admin_login" class="form-grid">
        <div class="field">
          <label for="login">Username</label>
          <input id="login" type="text" name="username" autocomplete="username" required<?php echo $failed ? ' aria-invalid="true"' : ''; ?>>
        </div>
        <div class="field">
          <label for="pass">Password</label>
          <input id="pass" type="password" name="password" autocomplete="current-password" required<?php echo $failed ? ' aria-invalid="true"' : ''; ?>>
        </div>
        <button type="submit" class="btn btn-dark btn-block"><?php echo icon('log-in'); ?> Sign in</button>
      </form>
      <p class="switch"><a href="<?php echo e(url('index.php')); ?>"><?php echo icon('arrow-left'); ?> Back to the website</a></p>
    </div>
  </section>
  <aside class="auth-split-panel" aria-label="About the admin panel">
    <p class="eyebrow">Progress Business</p>
    <p class="display">Keep the newsroom fresh.</p>
    <ul class="checks on-dark">
      <li><?php echo icon('check'); ?> Publish articles with a cover image</li>
      <li><?php echo icon('check'); ?> Edit titles, text and images at any time</li>
      <li><?php echo icon('check'); ?> Remove an article together with its comments</li>
    </ul>
    <div class="mini-table" aria-hidden="true">
      <span></span><span></span><span></span><span></span>
    </div>
  </aside>
</main>
</body>
</html>
