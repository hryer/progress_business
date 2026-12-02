<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

$view = 6;
$total_data = (int) $koneksi->query('SELECT COUNT(*) FROM product_tbl')->fetch_row()[0];
$total_page = max(1, (int) ceil($total_data / $view));
$page_aktif = max(1, (int) ($_GET['page'] ?? 1));
$awaldata = ($page_aktif - 1) * $view;

$stmt = $koneksi->prepare('SELECT * FROM product_tbl ORDER BY id_product LIMIT ?, ?');
$stmt->bind_param('ii', $awaldata, $view);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

page_start('Products & services', 'products', ['description' => 'Products and services offered by Progress Business Company.']);
?>
<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Products &amp; services</p>
    <h1>Everything you need to grow</h1>
    <p>From a first business plan to export support: pick a package, or mix them into a programme that fits your company.</p>
  </div>
</section>
<section class="section-tight">
  <div class="container">
    <div class="toolbar">
      <?php search_form('search_product.php', 'Search products by name', '', 'Search products'); ?>
      <p class="result-note"><?php echo $total_data; ?> product<?php echo $total_data === 1 ? '' : 's'; ?> · page <?php echo $page_aktif; ?> of <?php echo $total_page; ?></p>
    </div>
    <?php if ($rows) { ?>
      <div class="product-grid">
        <?php foreach ($rows as $row) { product_card($row); } ?>
      </div>
    <?php } elseif ($total_data === 0) {
        empty_state('No products yet', 'Our catalogue is being prepared. Please check back soon.', 'box');
    } else {
        empty_state('This page is empty', 'There are no products on this page. Go back to the first page of the catalogue.', 'box', url('products.php'), 'First page');
    } ?>
    <?php pagination($page_aktif, $total_page, fn ($i) => url('products.php?page=' . $i), 'Product pages'); ?>
  </div>
</section>
<?php page_end();
