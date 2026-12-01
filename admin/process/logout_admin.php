<?php 
	include_once __DIR__ . "/../../config/config.php";

	unset($_SESSION['admin'], $_SESSION['csrf']);

	redirect('admin/index.php');
