<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

$id_product = (int) ($_GET['id_product'] ?? 0);
$stmt = $koneksi->prepare('SELECT * FROM product_tbl WHERE id_product = ?');
$stmt->bind_param('i', $id_product);
$stmt->execute();
$rowproduct = $stmt->get_result()->fetch_assoc();

if (!$rowproduct) {
    http_response_code(404);
    page_start('Product not found', 'products');
    echo '<section class="section"><div class="container">';
    empty_state('Product not found', 'The product you are looking for does not exist or is no longer offered.', 'box', url('products.php'), 'Back to products', 'h1');
    echo '</div></section>';
    page_end();
    exit;
}

$stmt = $koneksi->prepare('SELECT * FROM product_tbl WHERE id_product <> ? ORDER BY id_product LIMIT 3');
$stmt->bind_param('i', $id_product);
$stmt->execute();
$others = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$img = url('product/' . $rowproduct['gambar_product']);

page_start($rowproduct['name_product'], 'products', ['description' => mb_substr(trim($rowproduct['description_product']), 0, 150, 'UTF-8')]);
?>
<section class="page-hero">
  <div class="container">
    <ol class="crumbs"><li><a href="<?php echo e(url('products.php')); ?>">Products</a></li><li aria-current="page"><?php echo e($rowproduct['name_product']); ?></li></ol>
    <h1><?php echo e($rowproduct['name_product']); ?></h1>
    <p>Product no. <?php echo str_pad((string) (int) $rowproduct['id_product'], 2, '0', STR_PAD_LEFT); ?> in our catalogue.</p>
  </div>
</section>
<section class="section-tight">
  <div class="container">
    <div class="product-detail">
      <a class="card media" href="<?php echo e($img); ?>" data-lightbox="product" data-title="<?php echo e($rowproduct['name_product']); ?>">
        <img src="<?php echo e($img); ?>" alt="<?php echo e($rowproduct['name_product']); ?>" width="480" height="480">
        <span class="visually-hidden">Enlarge image</span>
      </a>
      <div class="card card-pad info">
        <div class="meta"><span><?php echo icon('calendar'); ?>Listed <?php echo e(nice_date($rowproduct['createdate'])); ?></span><span class="badge">Available</span></div>
        <div class="desc">
          <?php foreach (preg_split('/\R\s*\R/', trim($rowproduct['description_product'])) as $p) { ?>
            <p><?php echo nl2br(e(trim($p))); ?></p>
          <?php } ?>
        </div>
        <ul class="feature-list">
          <li><?php echo icon('check'); ?><span>Fixed price agreed before we start</span></li>
          <li><?php echo icon('check'); ?><span>A named consultant as your single point of contact</span></li>
          <li><?php echo icon('check'); ?><span>Can be combined with any other service</span></li>
        </ul>
        <div class="hero-actions">
          <a class="btn btn-primary" href="<?php echo e(url('contact.php')); ?>"><?php echo icon('mail'); ?> Ask about this product</a>
          <a class="btn" href="<?php echo e(url('products.php')); ?>"><?php echo icon('arrow-left'); ?> All products</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php if ($others) { ?>
<section class="section-tight">
  <div class="container">
    <div class="section-head"><h2>Other services</h2></div>
    <div class="product-grid">
      <?php foreach ($others as $row) { product_card($row); } ?>
    </div>
  </div>
</section>
<?php } ?>
<?php page_end();
