<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

$search = trim((string) ($_GET['search'] ?? ''));
$like = '%' . addcslashes($search, '%_\\') . '%';
$view = 6;
$page_aktif = max(1, (int) ($_GET['page'] ?? 1));
$awaldata = ($page_aktif - 1) * $view;

$stmt = $koneksi->prepare('SELECT COUNT(*) FROM product_tbl WHERE name_product LIKE ?');
$stmt->bind_param('s', $like);
$stmt->execute();
$total = (int) $stmt->get_result()->fetch_row()[0];
$total_page = max(1, (int) ceil($total / $view));

$stmt = $koneksi->prepare('SELECT * FROM product_tbl WHERE name_product LIKE ? ORDER BY id_product LIMIT ?, ?');
$stmt->bind_param('sii', $like, $awaldata, $view);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

page_start($search === '' ? 'Search products' : 'Search: ' . $search, 'products');
?>
<section class="page-hero">
  <div class="container">
    <ol class="crumbs"><li><a href="<?php echo e(url('products.php')); ?>">Products</a></li><li aria-current="page">Search</li></ol>
    <h1><?php echo $search === '' ? 'Search products' : 'Results for &ldquo;' . e($search) . '&rdquo;'; ?></h1>
    <p>Searches product names.</p>
  </div>
</section>
<section class="section-tight">
  <div class="container">
    <div class="toolbar">
      <?php search_form('search_product.php', 'Search products by name', $search, 'Search products'); ?>
      <p class="result-note" role="status"><?php echo $total; ?> result<?php echo $total === 1 ? '' : 's'; ?></p>
    </div>
    <?php if ($rows) { ?>
      <div class="product-grid">
        <?php foreach ($rows as $row) { product_card($row); } ?>
      </div>
    <?php } elseif ($total === 0) {
        empty_state('No products found for “' . $search . '”', 'Try a shorter or different word, or browse the full catalogue.', 'search', url('products.php'), 'Browse all products');
    } else {
        empty_state('This page is empty', 'There are no more results on this page.', 'search', url('search_product.php?search=' . rawurlencode($search)), 'First page of results');
    } ?>
    <?php pagination($page_aktif, $total_page, fn ($i) => url('search_product.php?page=' . $i . '&search=' . rawurlencode($search)), 'Search result pages'); ?>
  </div>
</section>
<?php page_end();
