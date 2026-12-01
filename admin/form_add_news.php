<?php include_once __DIR__ . '/inc/auth.php'; ?>
 <!doctype html>
<html> 
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<title>Add News | Progress Business</title> 
<link rel="stylesheet" type="text/css" href="css/style.css" media="screen" />
<link rel="stylesheet" type="text/css" href="css/navi.css" media="screen" />
<link rel="icon" type="image/png" href="img/admin-button-icon-hi.png"/>
<script type="text/javascript" src="js/jquery-1.7.2.min.js"></script>
<script type="text/javascript" src="js/togel_menu.js"></script>
<style>.hide{ display:none !important;  /*visibility:hidden;*/ } </style>
</head>
<body>
<div class="wrap">
	<div id="header">
		<div id="top">
			<div class="left">
				<p>Welcome, <strong><?php echo e($_SESSION['admin']); ?></strong> [ <a href="process/logout_admin.php">logout</a> ]</p>
			</div>
			<div class="right">
				<div class="align-right">
					<span style="float:left;">Today :</span><p id="date"><strong></strong></p>
				</div>
			</div>
		</div>
		<div id="nav"> 
			<ul>
				<li class="upp"><a href="news_admin.php">News</a>
				</li>
			</ul>
		</div>
	</div>
	
	<div id="content">
		<div id="sidebar">
			<div class="box">
				<div class="h_title">&#8250; Menu Content</div>
				<ul id="home">
					<li class="b1"><a class="icon page" href="news_admin.php">News </a></li>
				</ul>
			</div>
		</div>
		<div id="main">
        
        
		  <div class="clear"></div>
          
            
            <div class="full_w" id="form_geje">
			  <div class="h_title">Add News </div>
				<form action="process/adding_news.php" method="post" enctype="multipart/form-data">
					<input type="hidden" name="token" value="<?php echo e($_SESSION['csrf']); ?>">
					<div class="element">
						<label for="title"> Title <span class="red">(required)</span></label>
						<input id="title" name="title" class="text" required maxlength="255" />
					</div>
                    
                    <div class="element">  
                    	
                        <label for="description"> Description <span class="red">(required)</span></label>
						<textarea class="textarea" name="description" rows="10" required></textarea>
 
                    </div>
                    
                    <div class="element">
						<label for="gambar">File Gambar <span class="red">(required, JPG/PNG/GIF/WEBP, max 2 MB)</span></label>
						<input type="file" name="images" accept="image/jpeg,image/png,image/gif,image/webp" required />
					</div>

					<div class="entry">
					  <button type="submit" class="add">Save </button> <button type="button" class="cancel" onclick="location.href='news_admin.php'">Cancel</button>
					</div>
				</form>
		  </div>
            
            
	  </div>
		<div class="clear"></div>
	</div>

	<div id="footer">
		<div class="left">
			<p>Admin Panel: <a href="../index.php">Progress Business</a></p>
		</div>
		<div class="right">
			<p>@ 2017 </p>
		</div>
	</div>
</div>

</body>

<script>
var d = new Date();
document.getElementById("date").innerHTML = d.toDateString();
</script>

</html>