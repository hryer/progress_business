<?php include_once __DIR__ . '/config/config.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Services</title>
<link href="css/style.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="lightbox/css/lightbox.css" type="text/css">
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
   <!--  END HEADER  -->
   <div id="greenLine"></div> 
   <div id="content">
        	
            <div class="container">
                <div class="top">
                    <form action="search_product.php" method="get">
                    <style>
                        .top{height: 25px;padding:10px;}
                        .top form{float:left; width: 250px;}
                    </style>
                        <input type="text" name="search" placeholder="cari product" value="<?php echo e($_GET['search'] ?? ''); ?>">
                        <input type="submit" value="search">
                    </form>
            </div>
            
             <?php 
                $search = trim((string) ($_GET['search'] ?? ''));
                $like = '%' . addcslashes($search, '%_\\') . '%';
                $view = 6;
                $page_aktif = max(1, (int) ($_GET['page'] ?? 1));
                $awaldata = ($page_aktif-1)*$view;

                $stmt = $koneksi->prepare("SELECT COUNT(*) FROM product_tbl WHERE name_product LIKE ?");
                $stmt->bind_param('s', $like);
                $stmt->execute();
                $total = (int) $stmt->get_result()->fetch_row()[0];

                $stmt = $koneksi->prepare("SELECT * FROM product_tbl WHERE name_product LIKE ? ORDER BY id_product LIMIT ?, ?");
                $stmt->bind_param('sii', $like, $awaldata, $view);
                $stmt->execute();
                $qproduct = $stmt->get_result();
                if ($total === 0) { ?>
                <p style="padding:10px; clear:both;">No products found for &quot;<?php echo e($search); ?>&quot;.</p>
             <?php }
                while ($rowproduct = $qproduct->fetch_assoc()) {
             ?>

                <div class="product_item">
                	<div class="number_icon"><?php echo (int) $rowproduct['id_product']; ?></div>
                    <h2 class="product_title"><?php echo e($rowproduct['name_product']); ?></h2>
                	<a class="example-image-link" href="product/<?php echo e($rowproduct['gambar_product']); ?>" data-lightbox="example-set" data-title="<?php echo e($rowproduct['name_product']); ?>"><img width="150px" height="150px" src="product/<?php echo e($rowproduct['gambar_product']); ?>"></a>
                    <p class="product_desc">
                   <?php echo excerpt($rowproduct['description_product'],110); ?>
                    </p>
                    <a href="product_detail.php?id_product=<?php echo (int) $rowproduct['id_product']; ?>" class="detail_product">Read More</a>
                </div>
               <?php 
                    }
                ?>
         
            <?php if ($total>$view) { ?>
             <?php 
                    // hal yang didapat (ceil pembulatan ke atas)
                    $total_page = ceil($total/$view);
                ?>

                <div class="pagination" style="padding-top: 10px; height:30px; clear:both; ">
                  <?php for ($i=1; $i<=$total_page ; $i++) { 
                    if($i==$page_aktif){ ?>
                      <div class="pagelinkactive">
                        <?php echo $i; ?>
                      </div>
                    <?php } else{?>
                      <a href="?page=<?php echo $i; ?>&amp;search=<?php echo urlencode($search); ?>" class="pagelink">
                        <?php echo $i; ?>
                      </a>
                  <?php } 
                }?>

                
            </div>
           <?php } ?> 
            </div>
       </div> 
    
     <style>
          .pagelinkactive{
            background-color: #60b000;
            color:#fff;
            text-align: center;
            height: 20px;
            width: 25px;
            display: block;
            float: left;
            border-radius: 3px;
            margin-right: 5px;
            margin-top: 50px;
          }

          .pagelink{
            background-color: #000;
            color:#fff;
            text-align: center;
            height: 20px;
            width: 25px;
            display: block;
            float: left;
            border-radius: 3px;
            margin-top: 50px;

            margin-right: 5px;
            text-decoration: none;
          }

          .pagelink:hover{
            background-color: #60b000;
          }

        </style>

	   <div id="footer">
        
        	<div class="container">
            	<p> Copyright &copy; Your Company All Right Reserved</p>
            </div>
        
       </div>
<!-- <! END FOOTER  --> 
</div>
	<script src="lightbox/js/jquery-1.11.0.min.js"></script>
	<script src="lightbox/js/lightbox.js"></script>
</body>
</html>
