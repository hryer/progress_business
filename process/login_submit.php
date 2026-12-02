<?php
	include_once __DIR__ . "/../config/config.php";

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		redirect('login.php');
	}

	$username = (string) ($_POST['username'] ?? '');
	$password = (string) ($_POST['password'] ?? '');
	$next = safe_next($_POST['next'] ?? 'index.php');

	$stmt = $koneksi->prepare("SELECT username, password FROM user_tbl WHERE username = ?");
	$stmt->bind_param('s', $username);
	$stmt->execute();
	$rowuser = $stmt->get_result()->fetch_assoc();

	if ($rowuser && password_verify($password, $rowuser['password'])) {
		session_regenerate_id(true);
		$_SESSION['username'] = $rowuser['username'];
		flash('success', 'Welcome back, ' . $rowuser['username'] . '! You are now logged in.');
		redirect($next);
	}

	redirect('login.php?error=1&next=' . rawurlencode($next));
