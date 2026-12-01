<?php 
	include_once __DIR__ . "/../config/config.php";

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		redirect('index.php');
	}

	$username = (string) ($_POST['username'] ?? '');
	$password = (string) ($_POST['password'] ?? '');

	$stmt = $koneksi->prepare("SELECT username, password FROM user_tbl WHERE username = ?");
	$stmt->bind_param('s', $username);
	$stmt->execute();
	$rowuser = $stmt->get_result()->fetch_assoc();

	if ($rowuser && password_verify($password, $rowuser['password'])) {
		session_regenerate_id(true);
		$_SESSION['username'] = $rowuser['username'];
		redirect('index.php');
	} else {
		echo "Username / Password yang anda masukan salah <br>
		<a href='../index.php'> Kembali ke Home</a> atau Silahkan
		<a href='../register.php'> Registrasi </a>  ";
	}
