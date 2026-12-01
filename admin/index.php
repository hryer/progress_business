<?php include_once __DIR__ . '/../config/config.php';
	if (!empty($_SESSION['admin'])) { redirect('admin/news_admin.php'); } ?>
<!doctype html>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<title> Login Admin | Progress Business</title>
<link rel="stylesheet" type="text/css" href="css/login.css" media="screen" />
<style>
#main .demo_login{ margin: 0 0 8px 0; border-radius: 5px; overflow: hidden; border: 1px solid #b7d98f; }
#main .demo_login p{ margin: 0; font-size: 12px; line-height: 1.6; }
#main .demo_login button{ margin-left: 4px; font-size: 11px; padding: 1px 6px; cursor: pointer; }
</style>
</head>
<body>
<div class="wrap">
	<div id="content">
		<div id="main">
			<div class="n_ok demo_login">
				<p><strong>Demo</strong> admin account &mdash; username <strong>admin</strong>, password <strong>admin123</strong>
				<button type="button" id="demo_fill">Fill login form</button></p>
			</div>
			<div class="full_w">
				<form action="process/login_admin.php" method="post" id="admin_login">
					<label for="login">Username:</label>
					<input id="login" name="username" class="text" required />
					<label for="pass">Password:</label>
					<input id="pass" name="password" type="password" class="text" required />
					<div class="sep">
						<?php if(isset($_GET['error1']))
						{echo "<p style='color:red; font-size:14px; text-align:center;'>Maaf Username / Password Yang Anda Masukan Salah</p>";
						}else if(isset($_GET['error2'])){
							echo "<p style='color:red; font-size:14px; text-align:center;'>Silahkan login terlebih dahulu</p>";
							}
						 ?>
						
                    </div>
					<button type="submit" class="ok">Login</button>
				</form>
			</div>
			<div class="footer">&raquo; <a href="../index.php">Progress Business</a> | Admin Panel</div>
		</div>
	</div>
</div>

<script>
document.getElementById('demo_fill').onclick = function () {
	document.getElementById('login').value = 'admin';
	document.getElementById('pass').value = 'admin123';
};
</script>
</body>
</html>
