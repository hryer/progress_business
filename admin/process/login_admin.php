<?php 
	include_once __DIR__ . "/../../config/config.php";

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		redirect('admin/index.php');
	}

	$username = (string) ($_POST['username'] ?? '');
	$password = (string) ($_POST['password'] ?? '');

	$stmt = $koneksi->prepare("SELECT username, password FROM admin_tbl WHERE username = ?");
	$stmt->bind_param('s', $username);
	$stmt->execute();
	$rowuser = $stmt->get_result()->fetch_assoc();

	if ($rowuser && password_verify($password, $rowuser['password'])) {
		session_regenerate_id(true);
		$_SESSION['admin'] = $rowuser['username'];
		$_SESSION['csrf'] = bin2hex(random_bytes(16));
		redirect('admin/news_admin.php');
	} else {
		redirect('admin/index.php?error1');
	}
