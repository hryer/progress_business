<?php
	include_once __DIR__ . "/../config/config.php";

	unset($_SESSION['username'], $_SESSION['csrf_site']);
	flash('info', 'You have been logged out.');

	redirect('index.php');
