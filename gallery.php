<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

// Portfolio pieces in images/image_gallery (file => caption).
$items = [
    'p1.jpg' => 'Restaurant identity letterpressed on kraft paper',
    'p2.jpg' => 'Music store pattern illustration',
    'p3.jpg' => 'Line-art portrait poster',
    'p4.jpg' => '"Never stop learning" hand lettering',
    'p5.jpg' => 'Design studio emblem foil stamp',
    'p6.jpg' => 'Isometric city map for a tourism board',
    'p7.jpg' => 'Mascot illustration for a kids brand',
    'p8.jpg' => 'Tool icon sketches for a hardware chain',
    'p9.jpg' => 'City skyline event poster',
    'p10.jpg' => 'Product render of a black chronograph',
    'p11.jpg' => 'Red letterpress business cards',
    'p12.jpg' => 'Low-poly landscape for an annual report',
    'p14.jpg' => 'Gold-foil business card for a studio',
    'p15.jpg' => 'Pop-art portrait campaign visual',
];

page_start('Gallery', 'gallery', ['description' => 'Selected work from Progress Business Company projects.']);
?>
<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Gallery</p>
    <h1>Selected work</h1>
    <p>Brand, print and illustration pieces we produced with clients as part of their growth programmes. Select an image to view it larger.</p>
  </div>
</section>
<section class="section-tight">
  <div class="container">
    <ul class="gallery-grid">
      <?php foreach ($items as $file => $caption) { $src = url('images/image_gallery/' . $file); ?>
      <li class="gallery-item">
        <a href="<?php echo e($src); ?>" data-lightbox="gallery" data-title="<?php echo e($caption); ?>">
          <figure>
            <img src="<?php echo e($src); ?>" alt="<?php echo e($caption); ?>" width="900" height="600" loading="lazy">
            <figcaption><span><?php echo e($caption); ?></span><?php echo icon('zoom'); ?></figcaption>
          </figure>
        </a>
      </li>
      <?php } ?>
    </ul>
  </div>
</section>
<?php page_end();
