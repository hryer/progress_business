<?php 
	include_once __DIR__ . "/../config/config.php";

	unset($_SESSION['username']);

	redirect('index.php');
