<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

$next = safe_next($_GET['next'] ?? 'index.php');
if (isset($_SESSION['username'])) {
    redirect($next);
}
$failed = isset($_GET['error']);

page_start('Member log in', '', ['description' => 'Log in to your Progress Business member account.']);
?>
<div class="container auth-wrap">
  <div class="card card-pad auth-card">
    <p class="eyebrow">Members</p>
    <h1>Welcome back</h1>
    <p class="sub">Log in to comment on news articles.</p>
    <?php if ($failed) { alert('error', 'The username or password you entered is incorrect. Please try again or register a new account.'); } ?>
    <div class="demo-box">
      <span><strong>Demo</strong> member: <code>demo</code> / <code>demo123</code></span>
      <button class="btn btn-sm" type="button" data-fill='{"#login-username":"demo","#login-password":"demo123"}'>Fill</button>
    </div>
    <form action="<?php echo e(url('process/login_submit.php')); ?>" method="post" id="member_login" class="form-grid">
      <input type="hidden" name="next" value="<?php echo e($next); ?>">
      <div class="field">
        <label for="login-username">Username</label>
        <input id="login-username" type="text" name="username" autocomplete="username" required<?php echo $failed ? ' aria-invalid="true"' : ''; ?>>
      </div>
      <div class="field">
        <label for="login-password">Password</label>
        <input id="login-password" type="password" name="password" autocomplete="current-password" required<?php echo $failed ? ' aria-invalid="true"' : ''; ?>>
      </div>
      <button class="btn btn-primary btn-block" type="submit"><?php echo icon('log-in'); ?> Log in</button>
    </form>
    <p class="switch">New here? <a href="<?php echo e(url('register.php')); ?>">Create a member account</a></p>
  </div>
</div>
<?php page_end();
