<?php 
	include_once __DIR__ . "/../inc/auth.php";
	require_post_token();

	$id_news = (int) ($_POST['id_news'] ?? 0);

	$stmt = $koneksi->prepare("SELECT title FROM news_tbl WHERE id_news = ?");
	$stmt->bind_param('i', $id_news);
	$stmt->execute();
	$deleted = $stmt->get_result()->fetch_assoc();

	$stmt = $koneksi->prepare("DELETE FROM news_comment_tbl WHERE id_news = ?");
	$stmt->bind_param('i', $id_news);
	$stmt->execute();

	$stmt = $koneksi->prepare("DELETE FROM news_tbl WHERE id_news = ?");
	$stmt->bind_param('i', $id_news);
	$stmt->execute();

	if ($deleted) {
		flash('success', 'Article “' . $deleted['title'] . '” and its comments were deleted.');
	}
	redirect('admin/news_admin.php');
