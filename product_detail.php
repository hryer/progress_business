<?php include_once __DIR__ . '/config/config.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Product Detail</title>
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
                $id_product = (int) ($_GET['id_product'] ?? 0);
                $stmt = $koneksi->prepare("SELECT * FROM product_tbl WHERE id_product = ?");
                $stmt->bind_param('i', $id_product);
                $stmt->execute();
                $rowproduct = $stmt->get_result()->fetch_assoc();
                if (!$rowproduct) {
            ?>
                <div class="newsitemd">
                    <h2 class="news_title">Product not found</h2>
                    <p class="news_desc"><a href="products.php">&laquo; Back to products</a></p>
                </div>
            <?php } else { ?>
 
                <div class="newsitemd">
					
                    <h2 class="news_title"><?php echo e($rowproduct['name_product']); ?></h2>
                    <p class="crt_date"><?php echo e($rowproduct['createdate']); ?></p>
                    <div class="clear"></div>
                    <p class="news_desc">
                    <img src="product/<?php echo e($rowproduct['gambar_product']); ?>" align="left"> 
                      <?php echo nl2br(e($rowproduct['description_product'])); ?>
                    </p>
                </div>

                 <div class="comment_wrap">
                 	<h1>Comments (4)</h1>
                   
                 	<div class="comment_list">
                    	<div class="user_photo">
                         <img src="photo_member/profile-5.png" />
                        </div>
                        <div class="box_desc">
                          <h2>Gladis</h2>
                          <p> Mauris tincidunt, nulla quis rhoncus malesuada, nibh ante pulvinar dolor, ut lacinia libero risus nec orci.tiam auctor tincidunt augue at pharetra. Morbi velit eros, sagittis in facilisis non, rhoncus </p>
                          <span>2014-03-28 11:41:11</span>
                        </div>
    
                    </div>
                    
                    <div class="comment_list">
                    	<div class="user_photo">
                         <img src="photo_member/profile-2.jpg" />
                        </div>
                        <div class="box_desc">
                          <h2>Supriadi</h2>
                          <p> Mauris tincidunt, nulla quis rhoncus malesuada, nibh ante pulvinar dolor, ut lacinia libero risus nec orci.tiam auctor tincidunt augue at pharetra. Morbi velit eros, sagittis in facilisis non, rhoncus </p>
                          <span>2014-03-28 11:41:11</span>
                        </div>
    
                    </div>
                    
                    <div class="comment_list">
                    	<div class="user_photo">
                         <img src="photo_member/profile-1.jpg" />
                        </div>
                        <div class="box_desc">
                          <h2>Kodir</h2>
                          <p> Mauris tincidunt, nulla quis rhoncus malesuada, nibh ante pulvinar dolor, ut lacinia libero risus nec orci.tiam auctor tincidunt augue at pharetra. Morbi velit eros, sagittis in facilisis non, rhoncus </p>
                          <span>2014-03-28 11:41:11</span>
                        </div>
    
                    </div>
                    
                    <div class="comment_list">
                    	<div class="user_photo">
                         <img src="photo_member/profile-3.jpg" />
                        </div>
                        <div class="box_desc">
                          <h2>Parno</h2>
                          <p> Mauris tincidunt, nulla quis rhoncus malesuada, nibh ante pulvinar dolor, ut lacinia libero risus nec orci.tiam auctor tincidunt augue at pharetra. Morbi velit eros, sagittis in facilisis non, rhoncus </p>
                          <span>2014-03-28 11:41:11</span>
                        </div>
    
                    </div>
                 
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
