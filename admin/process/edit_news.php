<?php 
	include_once __DIR__ . "/../inc/auth.php";
	require_post_token();

	$id_news = (int) ($_POST['id_news'] ?? 0);
	$title = mb_substr(trim((string) ($_POST['title'] ?? '')), 0, 255, 'UTF-8');
	$description = trim((string) ($_POST['description'] ?? ''));

	if ($title !== '' && $description !== '') {
		$image = store_uploaded_image('images', __DIR__ . '/../../news_images');
		if ($image !== null) {
			$stmt = $koneksi->prepare("UPDATE news_tbl SET title = ?, description = ?, images = ? WHERE id_news = ?");
			$stmt->bind_param('sssi', $title, $description, $image, $id_news);
		} else {
			$stmt = $koneksi->prepare("UPDATE news_tbl SET title = ?, description = ? WHERE id_news = ?");
			$stmt->bind_param('ssi', $title, $description, $id_news);
		}
		$stmt->execute();
	}

	redirect('admin/news_admin.php');
