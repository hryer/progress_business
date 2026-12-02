<?php
	include_once __DIR__ . "/../inc/auth.php";
	require_post_token();

	$title = mb_substr(trim((string) ($_POST['title'] ?? '')), 0, 255, 'UTF-8');
	$description = trim((string) ($_POST['description'] ?? ''));

	// Keep what was typed so the form can be refilled after an error.
	$_SESSION['news_old'] = compact('title', 'description');

	if ($title === '') {
		redirect('admin/form_add_news.php?error=title');
	}
	if ($description === '') {
		redirect('admin/form_add_news.php?error=description');
	}
	$images = store_uploaded_image('images', __DIR__ . '/../../news_images');
	if ($images === null) {
		redirect('admin/form_add_news.php?error=images');
	}

	$stmt = $koneksi->prepare("INSERT INTO news_tbl (title,description,images,createdate) VALUES (?,?,?,now())");
	$stmt->bind_param('sss', $title, $description, $images);
	$stmt->execute();

	unset($_SESSION['news_old']);
	flash('success', 'Article “' . $title . '” was published.');
	redirect('admin/news_admin.php');
