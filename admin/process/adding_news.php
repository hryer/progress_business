<?php 
	include_once __DIR__ . "/../inc/auth.php";
	require_post_token();

	$title = trim((string) ($_POST['title'] ?? ''));
	$description = trim((string) ($_POST['description'] ?? ''));
	$images = store_uploaded_image('images', __DIR__ . '/../../news_images');

	if ($title !== '' && $description !== '' && $images !== null) {
		$title = mb_substr($title, 0, 255, 'UTF-8');
		$stmt = $koneksi->prepare("INSERT INTO news_tbl (title,description,images,createdate) VALUES (?,?,?,now())");
		$stmt->bind_param('sss', $title, $description, $images);
		$stmt->execute();
	}

	redirect('admin/news_admin.php');
