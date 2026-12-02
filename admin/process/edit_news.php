<?php
	include_once __DIR__ . "/../inc/auth.php";
	require_post_token();

	$id_news = (int) ($_POST['id_news'] ?? 0);
	$title = mb_substr(trim((string) ($_POST['title'] ?? '')), 0, 255, 'UTF-8');
	$description = trim((string) ($_POST['description'] ?? ''));

	$stmt = $koneksi->prepare("SELECT id_news FROM news_tbl WHERE id_news = ?");
	$stmt->bind_param('i', $id_news);
	$stmt->execute();
	if (!$stmt->get_result()->fetch_row()) {
		flash('error', 'That article does not exist any more.');
		redirect('admin/news_admin.php');
	}

	$back = "admin/form_edit_news.php?id_news=$id_news&error=";
	$_SESSION['news_old'] = compact('title', 'description');

	if ($title === '') {
		redirect($back . 'title');
	}
	if ($description === '') {
		redirect($back . 'description');
	}

	$picked = ($_FILES['images']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
	$image = store_uploaded_image('images', __DIR__ . '/../../news_images');
	if ($picked && $image === null) {
		redirect($back . 'images');
	}

	if ($image !== null) {
		$stmt = $koneksi->prepare("UPDATE news_tbl SET title = ?, description = ?, images = ? WHERE id_news = ?");
		$stmt->bind_param('sssi', $title, $description, $image, $id_news);
	} else {
		$stmt = $koneksi->prepare("UPDATE news_tbl SET title = ?, description = ? WHERE id_news = ?");
		$stmt->bind_param('ssi', $title, $description, $id_news);
	}
	$stmt->execute();

	unset($_SESSION['news_old']);
	flash('success', 'Changes to “' . $title . '” were saved.');
	redirect('admin/news_admin.php');
