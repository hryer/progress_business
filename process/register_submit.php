<?php 
	include_once __DIR__ . "/../config/config.php";

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		redirect('register.php');
	}

	$username = trim((string) ($_POST['username'] ?? ''));
	$password = (string) ($_POST['password'] ?? '');
	$email = trim((string) ($_POST['email'] ?? ''));
	$gender = in_array($_POST['gender'] ?? '', ['male', 'female'], true) ? $_POST['gender'] : 'male';
	$city = trim((string) ($_POST['city'] ?? ''));
	$address = trim((string) ($_POST['address'] ?? ''));

	// Keep what was typed (never the password) so the form can be refilled after an error.
	$_SESSION['register_old'] = compact('username', 'email', 'gender', 'city', 'address');

	if ($username === '' || mb_strlen($username) > 50 || $password === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $city === '') {
		redirect('register.php?error=invalid');
	}

	$stmt = $koneksi->prepare("SELECT 1 FROM user_tbl WHERE username = ?");
	$stmt->bind_param('s', $username);
	$stmt->execute();
	if ($stmt->get_result()->fetch_row()) {
		redirect('register.php?error=taken');
	}

	$photo = store_uploaded_image('photo_member', __DIR__ . '/../photo_member');
	if ($photo === null) {
		redirect('register.php?error=photo');
	}

	$hash = password_hash($password, PASSWORD_DEFAULT);
	$stmt = $koneksi->prepare("INSERT INTO user_tbl(username,password,city,email,gender,photo_member,address,joindate)
	VALUES (?,?,?,?,?,?,?,now())");
	$stmt->bind_param('sssssss', $username, $hash, $city, $email, $gender, $photo, $address);
	$stmt->execute();

	// Log the new member straight in.
	unset($_SESSION['register_old']);
	session_regenerate_id(true);
	$_SESSION['username'] = $username;
	flash('success', 'Welcome, ' . $username . '! Your member account is ready.');
	redirect('index.php');
