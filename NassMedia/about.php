<?php
$pageTitle = 'About Us';
$metaDesc  = 'Learn about Nass Media World — our story, mission, vision, and the team behind Nigeria\'s premier cinematic media production company.';
require_once __DIR__ . '/includes/functions.php';
$settings = getSettings();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- Page Hero -->
<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb"><li><a href="<?=BASE_URL?>">Home</a></li><li>About</li></ul>
    <h1>About <em style="font-style:normal;color:var(--accent)">Nass Media World</em></h1>
    <p>Our story, our mission, and the passionate team behind every frame.</p>
  </div>
</section>

<!-- ═══ STORY ═══ -->
<section class="nm-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 nm-reveal">
        <div style="position:relative">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=700&q=80"
               alt="Nass Media World Team" style="width:100%;border-radius:var(--radius-xl);aspect-ratio:4/3;object-fit:cover">
          <div style="position:absolute;bottom:-1.5rem;right:-1.5rem;background:var(--accent);color:#fff;padding:1.5rem 2rem;border-radius:var(--radius-lg);text-align:center;box-shadow:var(--shadow-glow)">
            <div style="font-size:2.5rem;font-weight:900;line-height:1">10<span style="font-size:1.2rem">+</span></div>
            <div style="font-size:0.7rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;opacity:0.85">Years of Excellence</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 nm-reveal">
        <span class="nm-overline d-block mb-2" style="font-size:0.75rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--accent)">Our Story</span>
        <h2>A Legacy of Authentic <em style="font-style:normal;color:var(--accent)">Storytelling</em></h2>
        <div class="nm-divider" style="margin:1.25rem 0 1.75rem;text-align:left"></div>
        <p style="color:var(--text-secondary);line-height:1.9;margin-bottom:1.25rem">
          <?= nl2br(htmlspecialchars($settings['about_story'] ?? 'Nass Media World is a premier media production company based in Nigeria, dedicated to authentic cinematic storytelling.')) ?>
        </p>
        <p style="color:var(--text-secondary);line-height:1.9">
          Over the years, we have documented communities, captured milestones, trained hundreds of media professionals, and produced content that resonates across Nigeria and beyond. Every project we take on is treated as an opportunity to contribute something lasting to the cultural record.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ MISSION & VISION ═══ -->
<section class="nm-section" style="background:var(--bg-secondary)">
  <div class="container">
    <div class="nm-section-header nm-reveal">
      <span class="nm-overline">Our Purpose</span>
      <h2>Mission & <em style="font-style:normal;color:var(--accent)">Vision</em></h2>
      <div class="nm-divider"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 nm-reveal">
        <div class="nm-mv-card h-100">
          <h3>Mission</h3>
          <p><?= htmlspecialchars($settings['about_mission'] ?? 'To tell authentic African stories with world-class cinematic quality that educates, inspires, and endures.') ?></p>
        </div>
      </div>
      <div class="col-md-6 nm-reveal">
        <div class="nm-mv-card h-100" style="border-top-color:var(--accent-gold)">
          <h3 style="color:var(--accent-gold)">Vision</h3>
          <p><?= htmlspecialchars($settings['about_vision'] ?? 'To be the leading media production house for African narratives.') ?></p>
        </div>
      </div>
    </div>

    <!-- Values -->
    <div class="row g-4 mt-3">
      <?php
      $values = [
        ['icon'=>'eye','title'=>'Authentic','desc'=>'We tell real stories with honesty and depth'],
        ['icon'=>'stars','title'=>'Excellence','desc'=>'Cinematic quality in everything we deliver'],
        ['icon'=>'people','title'=>'Community','desc'=>'Rooted in Nigerian culture, connected globally'],
        ['icon'=>'lightbulb','title'=>'Innovation','desc'=>'Embracing new technology and storytelling forms'],
      ];
      foreach($values as $v): ?>
      <div class="col-6 col-md-3 nm-reveal">
        <div style="text-align:center;padding:2rem 1rem;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg)">
          <div style="width:52px;height:52px;background:var(--accent-glow);border:1px solid var(--border-accent);border-radius:50%;display:grid;place-items:center;margin:0 auto 1rem;color:var(--accent);font-size:1.3rem">
            <i class="bi bi-<?=$v['icon']?>"></i>
          </div>
          <h5 style="font-size:1rem;font-weight:700;color:var(--text-primary)"><?=$v['title']?></h5>
          <p style="font-size:0.85rem;color:var(--text-muted)"><?=$v['desc']?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══ FOUNDER ═══ -->
<section class="nm-section">
  <div class="container">
    <div class="nm-section-header nm-reveal">
      <span class="nm-overline">Leadership</span>
      <h2>Meet the <em style="font-style:normal;color:var(--accent)">Founder</em></h2>
      <div class="nm-divider"></div>
    </div>
    <div class="nm-founder-card nm-reveal">
      <img src="<?= BASE_URL ?>/assets/images/NassMedia CEO.jpeg"
           alt="<?=htmlspecialchars($settings['founder_name']??'Nasiru Saidu')?> - Founder of Nass Media World"
           class="nm-founder-img" style="object-position: top;">
      <div>
        <span style="font-size:0.75rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--accent)">Founder & Creative Director</span>
        <h2 style="margin:0.5rem 0 0.25rem"><?=htmlspecialchars($settings['founder_name']??'Nasiru Saidu')?></h2>
        <p style="color:var(--accent-gold);font-size:0.9rem;margin-bottom:1.25rem"><?=htmlspecialchars($settings['founder_title']??'Filmmaker · Photographer · Media Entrepreneur')?></p>
        <p style="color:var(--text-secondary);line-height:1.9;max-width:600px">
          <?= !empty($settings['founder_bio']) ? htmlspecialchars($settings['founder_bio']) : 'Nasiru Saidu is a visionary filmmaker and the creative force behind Nass Media World. With a passion for authentic storytelling, he has led the company to become a premier name in Nigerian media production, specializing in cinematic documentaries and narrative films that resonate with global audiences.' ?>
        </p>
        <div class="nm-social-links mt-3">
          <a href="<?=htmlspecialchars($settings['social_twitter']??'#')?>" target="_blank"><i class="bi bi-twitter-x"></i></a>
          <a href="<?=htmlspecialchars($settings['social_instagram']??'#')?>" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="<?=htmlspecialchars($settings['social_linkedin']??'#')?>" target="_blank"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section style="background:var(--bg-secondary);border-top:1px solid var(--border);padding:5rem 0">
  <div class="container text-center nm-reveal">
    <h2 style="font-weight:900;margin-bottom:1rem">Work with us on your next <em style="font-style:normal;color:var(--accent)">project</em></h2>
    <p style="color:var(--text-secondary);max-width:500px;margin:0 auto 2rem">Whether you need documentary production, photography, or media training — we are here.</p>
    <a href="<?=BASE_URL?>/contact.php" class="btn btn-nm-primary btn-lg">Get In Touch <i class="bi bi-arrow-right ms-2"></i></a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
