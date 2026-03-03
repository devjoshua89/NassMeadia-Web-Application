<?php
$pageTitle = 'Film Production';
$metaDesc  = 'Explore Nass Media World\'s premier film production lines: Happily Together (Documentaries) and Happily Together Studios (Movies).';
require_once __DIR__ . '/includes/functions.php';

// Fetch projects for each product line
$docs = getProjectsByProductLine('happily_together', 6);
$movies = getProjectsByProductLine('happily_together_studios', 6);

require_once __DIR__ . '/includes/header.php';
?>

<!-- ═══ PAGE HERO ═══ -->
<section class="nm-page-hero" style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.unsplash.com/photo-1485846234645-a62644f84728?w=1920&q=80') center/cover no-repeat;">
  <div class="container">
    <ul class="nm-breadcrumb"><li><a href="<?=BASE_URL?>">Home</a></li><li>Film Production</li></ul>
    <h1 style="font-size: clamp(2.5rem, 6vw, 4.5rem); font-weight: 900; line-height: 1.1;">
      Film <em style="font-style:normal;color:var(--accent)">Production</em>
    </h1>
    <p style="max-width: 600px; font-size: 1.1rem; color: var(--text-secondary);">
      Two distinct paths. One cinematic standard. Discover our dedicated platforms for authentic documentaries and bold storytelling.
    </p>
  </div>
</section>

<!-- ═══ BRAND NAV ═══ -->
<section style="background: var(--bg-secondary); border-bottom: 1px solid var(--border); position: sticky; top: 72px; z-index: 100;">
  <div class="container d-flex justify-content-center gap-4 py-3">
    <a href="#happily-together" class="btn btn-ghost btn-sm text-uppercase tracking-widest fw-bold">Happily Together</a>
    <a href="#happily-together-studios" class="btn btn-ghost btn-sm text-uppercase tracking-widest fw-bold">Happily Together Studios</a>
  </div>
</section>

<!-- ═══ HAPPILY TOGETHER (DOCUMENTARIES) ═══ -->
<section id="happily-together" class="nm-section" style="background: var(--bg-primary);">
  <div class="container">
    <div class="row align-items-center g-5 mb-5">
      <div class="col-lg-6 nm-reveal">
        <div class="nm-brand-badge mb-3" style="color: #4ade80;">Authentic & Human</div>
        <h2 style="font-size: clamp(2rem, 4vw, 3rem); font-weight: 900; color: #fff;">
          Happily <em style="font-style:normal; color: #4ade80;">Together</em>
        </h2>
        <div class="nm-divider" style="background: #4ade80; text-align: left; margin: 1rem 0 1.5rem;"></div>
        <p style="color: var(--text-secondary); line-height: 1.8; font-size: 1.1rem;">
          Our dedicated platform for documentary storytelling. Happily Together focuses on the human condition, capturing authentic voices and documenting the stories that shape our world. From environmental crises to cultural preservation, we bring truth to the screen with cinematic integrity.
        </p>
        <div class="d-flex gap-3 mt-4">
          <div class="text-center p-3" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius);">
            <div style="font-size: 1.5rem; font-weight: 900; color: #4ade80;">50+</div>
            <div style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px;">Docs Produced</div>
          </div>
          <div class="text-center p-3" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius);">
            <div style="font-size: 1.5rem; font-weight: 900; color: #4ade80;">12</div>
            <div style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px;">Awards Won</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 nm-reveal">
        <div style="border-radius: var(--radius-xl); overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
          <img src="https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=800&q=80" alt="Happily Together Documentaries" style="width: 100%; aspect-ratio: 16/10; object-fit: cover;">
        </div>
      </div>
    </div>

    <!-- Doc Projects -->
    <div class="row g-4 nm-stagger">
      <?php if(empty($docs)): ?>
        <div class="col-12 text-center py-5" style="color: var(--text-muted);">
          No documentary projects currently featured. Check back soon.
        </div>
      <?php else: foreach($docs as $proj): ?>
        <div class="col-sm-6 col-lg-4">
          <a href="<?= BASE_URL ?>/project-detail.php?slug=<?= $proj['slug'] ?>" class="text-decoration-none">
            <div class="nm-media-card" style="--accent: #4ade80;">
              <div class="nm-media-thumb nm-aspect-16-9">
                <img src="<?= (strpos($proj['thumbnail'], 'http') === 0) ? $proj['thumbnail'] : UPLOAD_URL . $proj['thumbnail'] ?>" alt="<?= htmlspecialchars($proj['title']) ?>" loading="lazy">
                <div class="nm-media-overlay" style="background: linear-gradient(transparent, rgba(74, 222, 128, 0.4));"></div>
                <div class="nm-media-info">
                  <span class="nm-chip" style="background: #4ade80; color: #000;">Documentary</span>
                  <h3><?= htmlspecialchars($proj['title']) ?></h3>
                  <p><?= htmlspecialchars($proj['client']) ?></p>
                </div>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- ═══ HAPPILY TOGETHER STUDIOS (MOVIES) ═══ -->
<section id="happily-together-studios" class="nm-section" style="background: var(--bg-secondary); border-top: 1px solid var(--border);">
  <div class="container">
    <div class="row align-items-center g-5 mb-5 flex-lg-row-reverse">
      <div class="col-lg-6 nm-reveal">
        <div class="nm-brand-badge mb-3" style="color: var(--accent);">Cinematic & Bold</div>
        <h2 style="font-size: clamp(2rem, 4vw, 3rem); font-weight: 900; color: #fff;">
          Happily Together <em style="font-style:normal; color: var(--accent);">Studios</em>
        </h2>
        <div class="nm-divider" style="text-align: left; margin: 1rem 0 1.5rem;"></div>
        <p style="color: var(--text-secondary); line-height: 1.8; font-size: 1.1rem;">
          Our narrative film powerhouse. Happily Together Studios is dedicated to premium cinematic movies, shorts, and series. We push the boundaries of visual storytelling in Nigeria, blending technical excellence with compelling narratives that captivate audiences on the big screen.
        </p>
        <div class="d-flex gap-3 mt-4">
          <div class="text-center p-3" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius);">
            <div style="font-size: 1.5rem; font-weight: 900; color: var(--accent);">4K</div>
            <div style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px;">Production Standard</div>
          </div>
          <div class="text-center p-3" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius);">
            <div style="font-size: 1.5rem; font-weight: 900; color: var(--accent);">Global</div>
            <div style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px;">Distribution Focus</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 nm-reveal">
        <div style="border-radius: var(--radius-xl); overflow: hidden; box-shadow: 0 20px 40px rgba(229,9,20,0.15);">
          <img src="https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=800&q=80" alt="Happily Together Studios Movies" style="width: 100%; aspect-ratio: 16/10; object-fit: cover;">
        </div>
      </div>
    </div>

    <!-- Movie Projects -->
    <div class="row g-4 nm-stagger">
      <?php if(empty($movies)): ?>
        <div class="col-12 text-center py-5" style="color: var(--text-muted);">
          No studio projects currently featured. Check back soon.
        </div>
      <?php else: foreach($movies as $proj): ?>
        <div class="col-sm-6 col-lg-4">
          <a href="<?= BASE_URL ?>/project-detail.php?slug=<?= $proj['slug'] ?>" class="text-decoration-none">
            <div class="nm-media-card">
              <div class="nm-media-thumb nm-aspect-16-9">
                <img src="<?= (strpos($proj['thumbnail'], 'http') === 0) ? $proj['thumbnail'] : UPLOAD_URL . $proj['thumbnail'] ?>" alt="<?= htmlspecialchars($proj['title']) ?>" loading="lazy">
                <div class="nm-media-overlay"></div>
                <div class="nm-media-info">
                  <span class="nm-chip nm-chip-accent">Studios</span>
                  <h3><?= htmlspecialchars($proj['title']) ?></h3>
                  <p><?= htmlspecialchars($proj['client']) ?></p>
                </div>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section style="background: var(--bg-primary); padding: 5rem 0; border-top: 1px solid var(--border);">
  <div class="container text-center nm-reveal">
    <h2 style="font-weight: 900; margin-bottom: 1rem;">Ready to produce your next <em style="font-style:normal; color:var(--accent);">masterpiece?</em></h2>
    <p style="color: var(--text-secondary); max-width: 500px; margin: 0 auto 2rem;">Whether it's a deep-dive documentary or a cinematic narrative film, let's bring it to life.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= BASE_URL ?>/contact.php?subject=Happily Together Documentary" class="btn btn-nm-primary btn-lg">Start a Documentary</a>
      <a href="<?= BASE_URL ?>/contact.php?subject=Happily Together Studios Movie" class="btn btn-outline-nm btn-lg">Start a Movie</a>
    </div>
  </div>
</section>

<style>
.nm-brand-badge {
  font-size: 0.75rem;
  font-weight: 800;
  letter-spacing: 4px;
  text-transform: uppercase;
  display: inline-block;
}
.tracking-widest { letter-spacing: 0.15em; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>