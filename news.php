<?php include_once __DIR__ . '/config/config.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>News</title>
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
            
            <div class="container" clear:both;>
            
            <div class="top" >
                    <form action="search_news.php" method="get">
                    <style>
                        .top{height: 25px;padding:10px;}
                        .top form{float:left; width: 250px;}
                    </style>
                        <input type="text" name="search" placeholder="cari artikel">
                        <input type="submit" value="search">
                    </form>
            </div>
            
            <?php 
                $view = 3;
                $page_aktif = max(1, (int) ($_GET['page'] ?? 1));
                $awaldata = ($page_aktif-1)*$view;

                $stmt = $koneksi->prepare("SELECT * FROM news_tbl ORDER BY id_news LIMIT ?, ?");
                $stmt->bind_param('ii', $awaldata, $view);
                $stmt->execute();
                $qnews = $stmt->get_result();
                while ($rownews = $qnews->fetch_assoc()) {
                    $a = $rownews['createdate'];
            ?>

              <div class="newsitem">
                  <div class="date_circle"><p class="day">
                  <?php echo date('M', strtotime($a)); ?>
                  <span class="month">
                      <?php echo date('Y', strtotime($a)); ?>
                  </span></p></div>
                    <h2 class="news_title"><?php echo e($rownews['title']); ?></h2>
                    <div class="clear"></div>
                    <div class="img_box" style="width:221px; height:182px; float:left;">
                    <img src="news_images/<?php echo e($rownews['images']);?>" class="news_image"></div>
                    <p class="news_synopsis"><?php echo excerpt($rownews['description'],250); ?></p>
                    <a href="news_detail.php?id_news=<?php echo (int) $rownews['id_news']; ?>" class="link_detail">Read More</a>
                </div>
                
                <?php 
                    }
                    // Jumlah data yang sebenarnya
                    $total_data = (int) $koneksi->query("SELECT COUNT(*) FROM news_tbl")->fetch_row()[0];
                    // hal yang didapat (ceil pembulatan ke atas)
                    $total_page = ceil($total_data/$view);
                ?>

                <div class="pagination" style="padding-top: 10px; height:30px; ">
                  <?php for ($i=1; $i<=$total_page ; $i++) { 
                    if($i==$page_aktif){ ?>
                      <div class="pagelinkactive">
                        <?php echo $i; ?>
                      </div>
                    <?php } else{?>
                      <a href="?page=<?php echo $i; ?>" class="pagelink">
                        <?php echo $i; ?>
                      </a>
                  <?php } 
                }?>

                </div>
                
         
            </div><!--- END CONTENT WRAPPER -->
            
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
            margin-bottom: 1px;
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
            margin-right: 5px;
            margin-bottom: 1px;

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
 
</div>
</body>
</html>