<?php include_once __DIR__ . '/config/config.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>News Detail</title>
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
            <?php 
                $id_news = (int) ($_GET['id_news'] ?? 0);
                $stmt = $koneksi->prepare("SELECT * FROM news_tbl WHERE id_news = ?");
                $stmt->bind_param('i', $id_news);
                $stmt->execute();
                $rownews = $stmt->get_result()->fetch_assoc();
                if (!$rownews) {
            ?>
                <div class="newsitemd">
                    <h2 class="news_title">News not found</h2>
                    <p class="news_desc"><a href="news.php">&laquo; Back to news</a></p>
                </div>
            <?php } else { ?>
 
                <div class="newsitemd">
					
                    <h2 class="news_title"><?php echo e($rownews['title']); ?></h2>
                    <p class="crt_date"><?php echo e($rownews['createdate']); ?></p>
                    <div class="clear"></div>
                    <p class="news_desc">
                    <img src="news_images/<?php echo e($rownews['images']); ?>" align="left"> 
                      <?php echo nl2br(e($rownews['description'])); ?>
                    </p>
                </div>

                <?php if(isset($_SESSION['username'])){ 
                    $stmt = $koneksi->prepare("SELECT * FROM user_tbl WHERE username = ?");
                    $stmt->bind_param('s', $_SESSION['username']);
                    $stmt->execute();
                    $rowuser = $stmt->get_result()->fetch_assoc() ?: [];
                  ?>

                 <form class="comment_form" action="process/adding_comment.php" method="post">				<h4>Leave A Comment</h4>
                    
                    <input type="hidden" name="id_news" value="<?php echo $id_news; ?>"><br>

                    <input type="email" placeholder="Email" name="email" readonly
                    value="<?php echo e($rowuser['email'] ?? ''); ?>"><br>

                    <input type="text" placeholder="Username" name="username" readonly
                    value="<?php echo e($_SESSION['username']); ?>"><br>

                    <textarea name="comment" placeholder="Your Comment" required maxlength="2000"></textarea><br>
                	<input type="submit" value="Comment">
                 </form>
           <?php }else{?>
              <h1 style="padding:10px;">You must login first before comment</h1>
           <?php } ?>
                 <div class="comment_wrap">

                 <?php 
                        $stmt = $koneksi->prepare("SELECT * FROM news_comment_tbl WHERE id_news = ? ORDER BY createdate, id_comment");
                        $stmt->bind_param('i', $id_news);
                        $stmt->execute();
                        $qcomment = $stmt->get_result();
                  ?>
                 	<h1>Comments (<?php echo $qcomment->num_rows; ?>)</h1>
                    <?php while ($rowcomment = $qcomment->fetch_assoc()){ ?>
                    <div class="comment_list">
                    	<div class="user_photo">
                         <img src="photo_member/<?php echo e($rowcomment['photo_member'] ?: 'profile-4.jpg'); ?>" />
                        </div>
                        <div class="box_desc">
                          <h2><?php echo e($rowcomment['username']); ?></h2>
                          <p> <?php echo nl2br(e($rowcomment['comment'])); ?> </p>
                          <span><?php echo e($rowcomment['createdate']); ?></span>
                        </div>
    
                    </div>
                    <?php } ?>
                 
                 </div>
            <?php } ?>
                 
         		
            </div><!--- END CONTENT Container -->
            
        </div>
		<div id="footer">
        
        	<div class="container">
            	<p> Copyright &copy; Your Company All Right Reserved</p>
            </div>
        
        </div>
</div>
</body>
</html>
