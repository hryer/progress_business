<?php include_once __DIR__ . '/config/config.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Search News</title>
<link href="css/style.css" rel="stylesheet" type="text/css">
</head>

<body>
<div id="wrapper">
  <div id="header">
        
           <div class="container">

            <div id="container" clear:both;>
<?php include __DIR__ . '/inc/header_login.php'; ?>
        </div>

           		<img id="logo" src="images/logo.png">
                <div id="menu">
                	<ul>
                    	   <li class="nav1"><a href="index.php">HOME</a></li>
                        <li class="nav2"><a href="news.php">NEWS</a></li>
                        <li class="nav3"><a href="products.php">PRODUCTS</a></li>
                        <li class="nav4"><a href="contact.php">CONTACT</a></li> 
                        <li class="nav5"><a href="gallery.php">GALLERY</a></li>
                    </ul>
                </div>
           </div>
            
     </div>
   
   <div id="greenLine"></div>
   		<div id="content">
        	
            <div class="container">
            <div class="top">
                    <form action="search_news.php" method="get">
                    <style>
                        .top{height: 25px;padding:10px;}
                        .top form{float:left; width: 250px;}
                    </style>
                        <input type="text" name="search" placeholder="cari artikel" value="<?php echo e($_GET['search'] ?? ''); ?>">
                        <input type="submit" value="search">
                    </form>
            </div>
            
           <?php 
                $search = trim((string) ($_GET['search'] ?? ''));
                $like = '%' . addcslashes($search, '%_\\') . '%';
                $stmt = $koneksi->prepare("SELECT * FROM news_tbl WHERE title LIKE ? ORDER BY id_news");
                $stmt->bind_param('s', $like);
                $stmt->execute();
                $qnews = $stmt->get_result();
                if ($qnews->num_rows === 0) { ?>
                <p style="padding:10px; clear:both;">No news found for &quot;<?php echo e($search); ?>&quot;.</p>
           <?php }
                while ($rownews = $qnews->fetch_assoc()) {
                    $a = $rownews['createdate'];
             ?>

            	<div class="newsitem">
                	<div class="date_circle"><p class="day"><?php echo date('M', strtotime($a)); ?><span class="month"><?php echo date('Y', strtotime($a)); ?></span></p></div>
                    <h2 class="news_title"><?php echo e($rownews['title']); ?></h2>
                    <div class="clear"></div>
                    <div class="img_box" style="width:221px; height:182px; float:left;">
                    <img src="news_images/<?php echo e($rownews['images']); ?>" class="news_image"></div>
                    <p class="news_synopsis"><?php echo excerpt($rownews['description'],250); ?></p>
                    <a href="news_detail.php?id_news=<?php echo (int) $rownews['id_news']; ?>" class="link_detail">Read More</a>
                </div>
                
                 <?php 
                    }
                ?>
                
         
            </div><!--- END CONTENT WRAPPER -->
            
        </div>

		<div id="footer">
        
        	<div class="container">
            	<p> Copyright &copy; Your Company All Right Reserved</p>
            </div>
        
        </div>
 
</div>
</body>
</html>
