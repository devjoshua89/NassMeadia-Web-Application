<?php
$pageTitle = 'Our Services';
$metaDesc  = 'Explore Nass Media World\'s full range of media services: Documentary Filmmaking, Photography, Drone Coverage, Livestreaming, Media Training and more.';
require_once __DIR__ . '/includes/functions.php';
$services = getServices(true);
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb"><li><a href="<?=BASE_URL?>">Home</a></li><li>Services</li></ul>
    <h1>Our <em style="font-style:normal;color:var(--accent)">Services</em></h1>
    <p>Professional media solutions tailored to every storytelling need.</p>
  </div>
</section>

<!-- ═══ SERVICES GRID ═══ -->
<section class="nm-section">
  <div class="container">
    <div class="row g-4 nm-stagger">
      <?php foreach($services as $svc): ?>
      <div class="col-sm-6 col-lg-4">
        <div class="nm-service-card h-100" onclick="window.location='<?=BASE_URL?>/service-detail.php?slug=<?=$svc['slug']?>';" style="cursor:pointer">
          <?php if($svc['image']): ?>
          <div style="margin:-var(--space-4) -var(--space-4) var(--space-3);border-radius:var(--radius-lg) var(--radius-lg) 0 0;overflow:hidden">
            <img src="<?=UPLOAD_URL.$svc['image']?>" alt="<?=htmlspecialchars($svc['title'])?>" style="width:100%;aspect-ratio:16/9;object-fit:cover">
          </div>
          <?php endif; ?>
          <div class="nm-service-icon"><i class="bi bi-<?=htmlspecialchars($svc['icon'])?>"></i></div>
          <h3><?=htmlspecialchars($svc['title'])?></h3>
          <p><?=htmlspecialchars($svc['short_desc'])?></p>
          <a href="<?=BASE_URL?>/service-detail.php?slug=<?=$svc['slug']?>" class="nm-link">Learn More</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section style="background:var(--bg-secondary);border-top:1px solid var(--border);padding:5rem 0">
  <div class="container text-center nm-reveal">
    <h2 style="font-weight:900;margin-bottom:1rem">Ready to book a <em style="font-style:normal;color:var(--accent)">service?</em></h2>
    <p style="color:var(--text-secondary);max-width:480px;margin:0 auto 2rem">Tell us your project and we'll create something extraordinary together.</p>
    <a href="<?=BASE_URL?>/contact.php" class="btn btn-nm-primary btn-lg">Book a Service <i class="bi bi-arrow-right ms-2"></i></a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
