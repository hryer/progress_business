<?php
include_once __DIR__ . '/config/config.php';
include_once __DIR__ . '/inc/layout.php';

$latest = $koneksi->query(
    'SELECT n.*, (SELECT COUNT(*) FROM news_comment_tbl c WHERE c.id_news = n.id_news) AS comments
     FROM news_tbl n ORDER BY n.createdate DESC, n.id_news DESC LIMIT 3'
)->fetch_all(MYSQLI_ASSOC);
$counts = $koneksi->query(
    'SELECT (SELECT COUNT(*) FROM product_tbl) AS products, (SELECT COUNT(*) FROM user_tbl) AS members, (SELECT COUNT(*) FROM news_tbl) AS news'
)->fetch_assoc();

page_start('Business growth partners', 'home');
?>
<section class="hero" aria-labelledby="hero-title">
  <div class="container">
    <div>
      <p class="eyebrow">Progress Business Company</p>
      <h1 id="hero-title">Plans that turn into <em>progress</em>.</h1>
      <p class="lead">We help small and medium businesses write the plan, choose the strategy and read the numbers, so every quarter moves you a step further than the last.</p>
      <div class="hero-actions">
        <a class="btn btn-lime" href="<?php echo e(url('products.php')); ?>">Explore our services <?php echo icon('arrow-right'); ?></a>
        <a class="btn btn-outline-light" href="<?php echo e(url('contact.php')); ?>">Talk to a consultant</a>
      </div>
      <ul class="hero-proof">
        <li><strong>12+</strong><span>years advising SMEs</span></li>
        <li><strong><?php echo (int) $counts['products']; ?></strong><span>services &amp; products</span></li>
        <li><strong><?php echo (int) $counts['members']; ?></strong><span>registered members</span></li>
      </ul>
    </div>
    <div class="growth-card" aria-hidden="true">
      <header>
        <div><span>Client revenue, indexed</span><strong>+38% in 6 quarters</strong></div>
        <span class="badge badge-on-dark"><?php echo icon('trend'); ?> on track</span>
      </header>
      <div class="growth-bars">
        <span style="height:34%"></span><span style="height:42%"></span><span style="height:47%"></span>
        <span style="height:58%"></span><span style="height:71%"></span><span style="height:92%"></span>
      </div>
      <div class="growth-legend"><span>Q1</span><span>Q2</span><span>Q3</span><span>Q4</span><span>Q5</span><span>Q6</span></div>
      <div class="growth-foot">
        <div><small>Cash runway</small><b>14 months</b></div>
        <div><small>Plan milestones met</small><b>9 of 10</b></div>
      </div>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="pillars-title">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">What we do</p>
        <h2 id="pillars-title">Four ways we move your business forward</h2>
      </div>
      <a class="link-arrow" href="<?php echo e(url('products.php')); ?>">All services <?php echo icon('arrow-right'); ?></a>
    </div>
    <div class="pillars">
      <article class="card pillar">
        <span class="pillar-icon"><?php echo icon('target'); ?></span>
        <h3>Business planning</h3>
        <p>Turn an idea into a written plan: market sizing, pricing, financial projections and a 12-month roadmap you can actually follow.</p>
        <a class="link-arrow" href="<?php echo e(url('product_detail.php?id_product=1')); ?>">Planning kit <?php echo icon('arrow-right'); ?></a>
      </article>
      <article class="card pillar">
        <span class="pillar-icon"><?php echo icon('trend'); ?></span>
        <h3>Business strategy</h3>
        <p>Workshops with senior consultants to sharpen your positioning, pick the right goals and agree on the few things that matter.</p>
        <a class="link-arrow" href="<?php echo e(url('product_detail.php?id_product=2')); ?>">Strategy consulting <?php echo icon('arrow-right'); ?></a>
      </article>
      <article class="card pillar">
        <span class="pillar-icon"><?php echo icon('chart'); ?></span>
        <h3>Powerful analytics</h3>
        <p>One dashboard for sales, costs and customers, with a short weekly report that tells you what changed and why.</p>
        <a class="link-arrow" href="<?php echo e(url('product_detail.php?id_product=3')); ?>">Analytics <?php echo icon('arrow-right'); ?></a>
      </article>
      <article class="card pillar">
        <span class="pillar-icon"><?php echo icon('globe'); ?></span>
        <h3>Worldwide solutions</h3>
        <p>Export paperwork, partners, shipping and local regulations handled with you, so selling abroad stops being a gamble.</p>
        <a class="link-arrow" href="<?php echo e(url('product_detail.php?id_product=4')); ?>">Worldwide solutions <?php echo icon('arrow-right'); ?></a>
      </article>
    </div>
  </div>
</section>

<section class="section section-surface" aria-labelledby="about-title">
  <div class="container about">
    <div class="about-photo">
      <img src="<?php echo e(url('images/page1_img1.jpg')); ?>" alt="A smiling consultant standing in front of his team" width="221" height="182">
      <div class="stamp"><b>9 / 10</b>clients renew</div>
    </div>
    <div>
      <p class="eyebrow">Welcome, dear visitor</p>
      <h2 id="about-title">A small team that treats your numbers like its own</h2>
      <p>Progress Business Company is a consultancy for owners who are too busy running the business to step back and plan it. We sit down with you, look at the real figures and leave you with a plan, a dashboard and a team that knows what to do next.</p>
      <ul class="checks">
        <li><?php echo icon('check'); ?><span>One named consultant from the first call to the final report</span></li>
        <li><?php echo icon('check'); ?><span>Fixed prices agreed up front, no hourly surprises</span></li>
        <li><?php echo icon('check'); ?><span>Members get our news, templates and the right to join the discussion</span></li>
      </ul>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?php echo e(url('register.php')); ?>"><?php echo icon('user-plus'); ?> Become a member</a>
        <a class="btn" href="<?php echo e(url('gallery.php')); ?>">See our work</a>
      </div>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="latest-title">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Latest news</p>
        <h2 id="latest-title">From the newsroom</h2>
      </div>
      <a class="link-arrow" href="<?php echo e(url('news.php')); ?>">All news <?php echo icon('arrow-right'); ?></a>
    </div>
    <?php if ($latest) { ?>
    <div class="news-grid">
      <?php foreach ($latest as $row) { news_card($row, 'h3'); } ?>
    </div>
    <?php } else { empty_state('No news yet', 'New articles will appear here as soon as they are published.', 'news', '', '', 'h3'); } ?>
  </div>
</section>

<section class="section-tight">
  <div class="container">
    <div class="cta-band on-dark">
      <div>
        <h2>Ready to plan your next quarter?</h2>
        <p>Tell us where the business is today. We reply within one working day with a first idea and a fixed quote.</p>
      </div>
      <div class="hero-actions">
        <a class="btn btn-lime" href="<?php echo e(url('contact.php')); ?>"><?php echo icon('mail'); ?> Contact us</a>
      </div>
    </div>
  </div>
</section>
<?php page_end();
