<?php
/* Member login / welcome widget shown in the header of every public page. */
include_once __DIR__ . '/../config/config.php';
?>
          <div class="login" style="height: 30px; float: right; position: relative;">
          <?php if (isset($_SESSION['username'])) { ?>

          <p class="welcome">
            Halo, Selamat Datang <?php echo e($_SESSION['username']); ?>
            <a href="process/logout_submit.php">Log Out</a>
          </p>
          <?php } else { ?>
          <form action="process/login_submit.php" method="post" class="member_frm_lgn" id="member_login">
            <input type="text" name="username" placeholder="username" required>
            <input type="password" name="password" placeholder="password" required>
            <input type="submit" value="Login" >
            <a href="register.php"><input type="button" value="Register"></a>
          </form>
          <div class="demo_box">
            <strong>Demo</strong> member: <code>demo</code> / <code>demo123</code>
            <button type="button" onclick="var f=document.getElementById('member_login');f.username.value='demo';f.password.value='demo123';">Fill</button>
          </div>
          <?php } ?>
          </div>
