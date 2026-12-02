<?php 
	include_once __DIR__ . "/../config/config.php";

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		redirect('news.php');
	}

	$id_news = (int) ($_POST['id_news'] ?? 0);
	$comment = trim((string) ($_POST['comment'] ?? ''));

	// Only logged-in members may comment; name, email and photo come from their account.
	if (!isset($_SESSION['username'])) {
		redirect("news_detail.php?id_news=$id_news");
	}

	$stmt = $koneksi->prepare("SELECT username, email, photo_member FROM user_tbl WHERE username = ?");
	$stmt->bind_param('s', $_SESSION['username']);
	$stmt->execute();
	$rowuser = $stmt->get_result()->fetch_assoc();

	$stmt = $koneksi->prepare("SELECT id_news FROM news_tbl WHERE id_news = ?");
	$stmt->bind_param('i', $id_news);
	$stmt->execute();
	$exists = $stmt->get_result()->fetch_assoc();

	if (!csrf_valid()) {
		flash('error', 'Your session expired, please post the comment again.');
		redirect("news_detail.php?id_news=$id_news#comments");
	}

	if ($rowuser && $exists && $comment !== '') {
		$comment = mb_substr($comment, 0, 2000, 'UTF-8');
		$stmt = $koneksi->prepare("INSERT INTO news_comment_tbl 
				(id_news,username,email,photo_member,comment,createdate)
				VALUES (?,?,?,?,?,now())");
		$stmt->bind_param('issss', $id_news, $rowuser['username'], $rowuser['email'], $rowuser['photo_member'], $comment);
		$stmt->execute();
		flash('success', 'Thanks! Your comment has been posted.');
	} elseif ($comment === '') {
		flash('error', 'Please write a comment before posting.');
	}

	redirect("news_detail.php?id_news=$id_news#comments");
