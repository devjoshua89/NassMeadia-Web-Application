<?php
$pageTitle  = 'Home';
$metaDesc   = 'Nass Media World — Award-winning documentary filmmaking, photography, drone coverage, media production and training based in Nigeria.';
require_once __DIR__ . '/includes/functions.php';

$settings  = getSettings();
$services  = getServices(true);
$featured  = getFeaturedProjects(6);
$latestPosts = getLatestPosts(3);
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- ═══════════════════════════════════════════════════
  HERO SECTION
═══════════════════════════════════════════════════ -->
<section class="nm-hero" id="home-hero">
  <div class="nm-hero-bg" id="nm-hero-bg"
       style="background-image:url('https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=1920&q=80')">
  </div>
  <div class="nm-hero-overlay"></div>

  <!-- Slide indicators -->
  <div style="position:absolute;bottom:5rem;left:50%;transform:translateX(-50%);display:flex;gap:8px;z-index:3">
    <span style="width:32px;height:3px;background:var(--accent);border-radius:2px;opacity:1"></span>
    <span style="width:12px;height:3px;background:rgba(255,255,255,0.3);border-radius:2px"></span>
    <span style="width:12px;height:3px;background:rgba(255,255,255,0.3);border-radius:2px"></span>
  </div>

  <div class="container nm-hero-content">
    <div class="row">
      <div class="col-lg-8">
        <div class="nm-hero-overline">
          <i class="bi bi-camera-video me-2" style="color:var(--accent)"></i>
          Nigeria's Premier Media Production Studio
        </div>
        <h1>
          <?= htmlspecialchars($settings['hero_headline'] ?? 'Cinematic Stories.') ?><br>
          <em>Authentic Voices.</em>
        </h1>
        <p class="nm-hero-desc">
          <?= htmlspecialchars($settings['hero_subheadline'] ?? 'Documentary Filmmaking · Photography · Drone Coverage · Media Training') ?>
        </p>
        <div class="nm-hero-actions">
          <a href="<?= BASE_URL ?>/portfolio.php" class="btn btn-nm-primary btn-lg">
            <i class="bi bi-play-circle me-2"></i>View Portfolio
          </a>
          <a href="<?= BASE_URL ?>/contact.php" class="btn btn-outline-nm btn-lg">
            <i class="bi bi-calendar-check me-2"></i>Book a Service
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="nm-hero-scroll">Scroll</div>
</section>

<!-- ═══════════════════════════════════════════════════
  STATS STRIP
═══════════════════════════════════════════════════ -->
<section class="nm-stats-strip">
  <div class="container">
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3 nm-stat-item">
        <div class="nm-stat-number"><span class="nm-counter" data-target="150">0</span><span>+</span></div>
        <div class="nm-stat-label">Projects Completed</div>
      </div>
      <div class="col-6 col-md-3 nm-stat-item">
        <div class="nm-stat-number"><span class="nm-counter" data-target="80">0</span><span>+</span></div>
        <div class="nm-stat-label">Happy Clients</div>
      </div>
      <div class="col-6 col-md-3 nm-stat-item">
        <div class="nm-stat-number"><span class="nm-counter" data-target="10">0</span><span>+</span></div>
        <div class="nm-stat-label">Years Experience</div>
      </div>
      <div class="col-6 col-md-3 nm-stat-item">
        <div class="nm-stat-number"><span class="nm-counter" data-target="500">0</span><span>+</span></div>
        <div class="nm-stat-label">Students Trained</div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
  INTRO / ABOUT SNIPPET
═══════════════════════════════════════════════════ -->
<section class="nm-section" style="background:var(--bg-secondary)">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 nm-reveal">
        <div class="position-relative" style="border-radius:var(--radius-xl);overflow:hidden">
          <img src="https://images.unsplash.com/photo-1578674473215-9e07ee2e577d?w=800&q=80"
               alt="Nass Media World Studio"
               style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:var(--radius-xl)">
          <div style="position:absolute;bottom:1.5rem;left:1.5rem;background:rgba(0,0,0,0.85);backdrop-filter:blur(12px);border:1px solid var(--border);border-radius:var(--radius-md);padding:0.75rem 1.25rem">
            <span style="font-size:0.7rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--accent)">Our Studio</span>
            <p style="font-size:0.85rem;color:var(--text-secondary);margin:0">Jos, Nigeria</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6 nm-reveal">
        <span class="nm-overline d-block mb-2" style="font-size:0.75rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--accent)">About Nass Media World</span>
        <h2 style="font-size:clamp(1.75rem,3vw,2.5rem);font-weight:900;margin-bottom:1rem">
          Storytelling <em style="font-style:normal;color:var(--accent)">that moves</em> people
        </h2>
        <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:1.5rem">
          <?= htmlspecialchars($settings['about_story'] ?? 'Nass Media World is a premier media production and storytelling company based in Nigeria. We have spent years building a reputation for cinematic excellence and honest documentary filmmaking.') ?>
        </p>
        <div class="d-flex gap-4 mb-4">
          <div>
            <div style="font-size:1.5rem;font-weight:900;color:var(--text-primary)">150<span style="color:var(--accent)">+</span></div>
            <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px">Projects</div>
          </div>
          <div style="width:1px;background:var(--border)"></div>
          <div>
            <div style="font-size:1.5rem;font-weight:900;color:var(--text-primary)">8<span style="color:var(--accent)">+</span></div>
            <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px">Services</div>
          </div>
          <div style="width:1px;background:var(--border)"></div>
          <div>
            <div style="font-size:1.5rem;font-weight:900;color:var(--text-primary)">500<span style="color:var(--accent)">+</span></div>
            <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px">Students</div>
          </div>
        </div>
        <a href="<?= BASE_URL ?>/about.php" class="btn btn-nm-primary">
          Our Story <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
  FILM PRODUCTION LINES
═══════════════════════════════════════════════════ -->
<section class="nm-section" style="background:var(--bg-primary); border-top: 1px solid var(--border);">
  <div class="container">
    <div class="nm-section-header nm-reveal">
      <span class="nm-overline">Film Production</span>
      <h2>Two Distinct <em style="font-style:normal;color:var(--accent)">Brands</em></h2>
      <div class="nm-divider"></div>
      <p>Discover our specialized platforms for documentary and narrative filmmaking.</p>
    </div>

    <div class="row g-4">
      <!-- Happily Together -->
      <div class="col-md-6 nm-reveal">
        <div class="nm-brand-card" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=800&q=80') center/cover;">
          <div class="nm-brand-card-body">
            <span class="nm-chip" style="background:#4ade80; color:#000;">Documentary</span>
            <h3>Happily Together</h3>
            <p>Authentic voices. Human stories. Cinematic integrity.</p>
            <a href="<?= BASE_URL ?>/films.php#happily-together" class="btn btn-outline-light btn-sm">Explore Documentaries</a>
          </div>
        </div>
      </div>
      <!-- Happily Together Studios -->
      <div class="col-md-6 nm-reveal">
        <div class="nm-brand-card" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=800&q=80') center/cover;">
          <div class="nm-brand-card-body">
            <span class="nm-chip nm-chip-accent">Movies</span>
            <h3>Happily Together Studios</h3>
            <p>Premium narrative films. Bold visual storytelling.</p>
            <a href="<?= BASE_URL ?>/films.php#happily-together-studios" class="btn btn-nm-primary btn-sm">Explore Movies</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.nm-brand-card {
  height: 300px;
  border-radius: var(--radius-xl);
  overflow: hidden;
  position: relative;
  display: flex;
  align-items: flex-end;
  padding: 2rem;
  border: 1px solid var(--border);
  transition: all var(--transition);
}
.nm-brand-card:hover {
  transform: translateY(-5px);
  border-color: var(--accent);
}
.nm-brand-card-body h3 {
  font-size: 1.75rem;
  font-weight: 900;
  margin: 0.5rem 0;
  color: #fff;
}
.nm-brand-card-body p {
  color: rgba(255,255,255,0.8);
  font-size: 0.95rem;
  margin-bottom: 1.5rem;
}
</style>

<!-- ═══════════════════════════════════════════════════
  SERVICES SECTION
═══════════════════════════════════════════════════ -->
<section class="nm-section">
  <div class="container">
    <div class="nm-section-header nm-reveal">
      <span class="nm-overline">What We Do</span>
      <h2>Our <em style="font-style:normal;color:var(--accent)">Services</em></h2>
      <div class="nm-divider"></div>
      <p>Professional media solutions tailored to tell your story with cinematic excellence.</p>
    </div>

    <div class="row g-4 nm-stagger">
      <?php foreach(array_slice($services, 0, 8) as $svc): ?>
      <div class="col-sm-6 col-lg-3" data-category="service">
        <a href="<?= BASE_URL ?>/service-detail.php?slug=<?= $svc['slug'] ?>" class="text-decoration-none">
          <div class="nm-service-card">
            <div class="nm-service-icon">
              <i class="bi bi-<?= htmlspecialchars($svc['icon']) ?>"></i>
            </div>
            <h3><?= htmlspecialchars($svc['title']) ?></h3>
            <p><?= htmlspecialchars($svc['short_desc']) ?></p>
            <span class="nm-link">Learn More</span>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5 nm-reveal">
      <a href="<?= BASE_URL ?>/services.php" class="btn btn-outline-nm btn-lg">
        View All Services <i class="bi bi-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
  FEATURED PROJECTS
═══════════════════════════════════════════════════ -->
<section class="nm-section" style="background:var(--bg-secondary)">
  <div class="container">
    <div class="nm-section-header nm-reveal">
      <span class="nm-overline">Our Work</span>
      <h2>Featured <em style="font-style:normal;color:var(--accent)">Projects</em></h2>
      <div class="nm-divider"></div>
      <p>A selection of our finest cinematic and visual storytelling projects.</p>
    </div>

    <div class="row g-4">
      <?php if(empty($featured)): ?>
        <!-- Demo cards when DB empty -->
        <?php
        $demoProjects = [
          ['title'=>'Echoes of the Sahel','category'=>'Documentary','category_slug'=>'documentary','img'=>'https://images.unsplash.com/photo-1590004953392-6f270e4f5b54?w=600&q=80'],
          ['title'=>'Lagos in Motion','category'=>'Photography','category_slug'=>'photography','img'=>'https://images.unsplash.com/photo-1561022186-3e2f9f25d79c?w=600&q=80'],
          ['title'=>'Above the City','category'=>'Drone','category_slug'=>'drone','img'=>'https://images.unsplash.com/photo-1508444845599-5c89863b1c44?w=600&q=80'],
          ['title'=>'The Last Season','category'=>'Film','category_slug'=>'films','img'=>'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600&q=80'],
          ['title'=>'Cultural Festival','category'=>'Events','category_slug'=>'events','img'=>'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=600&q=80'],
          ['title'=>'Desert Bloom','category'=>'Documentary','category_slug'=>'documentary','img'=>'https://images.unsplash.com/photo-1584468365895-a085bb42fffb?w=600&q=80'],
        ];
        foreach($demoProjects as $p):
        ?>
        <div class="col-sm-6 col-lg-4 nm-reveal">
          <div class="nm-media-card">
            <div class="nm-media-thumb nm-aspect-16-9">
              <img src="<?= $p['img'] ?>" alt="<?= $p['title'] ?>" loading="lazy">
              <div class="nm-media-overlay"></div>
              <div class="nm-media-info">
                <span class="nm-chip nm-chip-accent"><?= $p['category'] ?></span>
                <h3><?= $p['title'] ?></h3>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach($featured as $proj): ?>
        <div class="col-sm-6 col-lg-4 nm-reveal">
          <a href="<?= BASE_URL ?>/project-detail.php?slug=<?= $proj['slug'] ?>" class="text-decoration-none">
            <div class="nm-media-card">
              <div class="nm-media-thumb nm-aspect-16-9">
                <?php if($proj['thumbnail']): ?>
                  <?php $thumbUrl = (strpos($proj['thumbnail'], 'http') === 0) ? $proj['thumbnail'] : UPLOAD_URL . $proj['thumbnail']; ?>
                  <img src="<?= $thumbUrl ?>" alt="<?= htmlspecialchars($proj['title']) ?>" loading="lazy">
                <?php else: ?>
                  <div style="background:var(--bg-elevated);display:flex;align-items:center;justify-content:center;height:100%">
                    <i class="bi bi-image" style="font-size:3rem;color:var(--text-muted)"></i>
                  </div>
                <?php endif; ?>
                <div class="nm-media-overlay"></div>
                <div class="nm-media-info">
                  <span class="nm-chip nm-chip-accent"><?= ucfirst($proj['category']) ?></span>
                  <h3><?= htmlspecialchars($proj['title']) ?></h3>
                  <?php if($proj['client']): ?>
                  <p><?= htmlspecialchars($proj['client']) ?></p>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="text-center mt-5 nm-reveal">
      <a href="<?= BASE_URL ?>/portfolio.php" class="btn btn-nm-primary btn-lg">
        <i class="bi bi-grid me-2"></i>View Full Portfolio
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
  TRAINING HIGHLIGHT
═══════════════════════════════════════════════════ -->
<section class="nm-section" style="background:linear-gradient(135deg,var(--bg-primary) 0%,rgba(229,9,20,0.04) 100%)">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5 nm-reveal">
        <span class="nm-overline d-block mb-2" style="font-size:0.75rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--accent)">Media Training</span>
        <h2 style="font-size:clamp(1.75rem,3vw,2.5rem);font-weight:900;margin-bottom:1rem">
          Build your career in <em style="font-style:normal;color:var(--accent)">media</em>
        </h2>
        <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:2rem">
          Join our professional media training programs and learn from active industry practitioners. 
          From camera operation to TV presentation — we build the next generation of Nigerian media professionals.
        </p>
        <div class="d-flex flex-column gap-3 mb-4">
          <?php
          $highlights = ['Camera Operation & Cinematography','Video Editing & Post Production','TV Presentation & Broadcast','Script Writing & Storytelling'];
          foreach($highlights as $h): ?>
          <div style="display:flex;align-items:center;gap:0.75rem">
            <span style="width:28px;height:28px;background:var(--accent-glow);border:1px solid var(--border-accent);border-radius:50%;display:grid;place-items:center;color:var(--accent);font-size:0.75rem;flex-shrink:0">✓</span>
            <span style="color:var(--text-secondary);font-size:0.95rem"><?= $h ?></span>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="<?= BASE_URL ?>/training.php" class="btn btn-nm-primary">
          Explore Training Programs <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
      <div class="col-lg-7 nm-reveal">
        <div class="row g-3">
          <?php
          $trainingImgs = [
            'https://images.unsplash.com/photo-1503389152951-9c3d8d7e4f5e?w=400&q=80',
            'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?w=400&q=80',
            'https://images.unsplash.com/photo-1593508512255-86ab42a8e620?w=400&q=80',
            'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=400&q=80',
          ];
          $trainingLabels = ['Camera Operation','Video Editing','TV Presentation','Drone Piloting'];
          foreach($trainingImgs as $k=>$img): ?>
          <div class="col-6">
            <div class="nm-media-card">
              <div class="nm-media-thumb nm-aspect-16-9">
                <img src="<?= $img ?>" alt="<?= $trainingLabels[$k] ?>" loading="lazy">
                <div class="nm-media-overlay"></div>
                <div class="nm-media-info">
                  <h3 style="font-size:0.85rem"><?= $trainingLabels[$k] ?></h3>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
  TESTIMONIALS
═══════════════════════════════════════════════════ -->
<section class="nm-section" style="background:var(--bg-secondary)">
  <div class="container">
    <div class="nm-section-header nm-reveal">
      <span class="nm-overline">Client Voices</span>
      <h2>What Our <em style="font-style:normal;color:var(--accent)">Clients Say</em></h2>
      <div class="nm-divider"></div>
    </div>

    <div class="row g-4 nm-stagger">
      <?php
      $testimonials = [
        ['text'=>'Nass Media World delivered a documentary that exceeded every expectation. Their attention to visual storytelling is unmatched in Nigeria.','author'=>'Amina Hassan','title'=>'Director, GreenAfrica NGO','img'=>'https://i.pravatar.cc/80?img=47'],
        ['text'=>'The drone footage they captured for our real estate project was breathtaking. Professional team, premium results.','author'=>'Ibrahim Musa','title'=>'CEO, Prime Properties Nigeria','img'=>'https://i.pravatar.cc/80?img=52'],
        ['text'=>'I completed the TV Presentation training and within months I was on screen. Life-changing program with exceptional coaches.','author'=>'Aisha Yusuf','title'=>'TV Presenter, NTA Kaduna','img'=>'https://i.pravatar.cc/80?img=44'],
      ];
      foreach($testimonials as $t): ?>
      <div class="col-md-4">
        <div class="nm-testimonial">
          <div class="nm-stars">★★★★★</div>
          <p>"<?= $t['text'] ?>"</p>
          <div class="nm-author">
            <img src="<?= $t['img'] ?>" alt="<?= $t['author'] ?>">
            <div>
              <div class="nm-author-name"><?= $t['author'] ?></div>
              <div class="nm-author-title"><?= $t['title'] ?></div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
  LATEST BLOG POSTS
═══════════════════════════════════════════════════ -->
<section class="nm-section">
  <div class="container">
    <div class="nm-section-header nm-reveal">
      <span class="nm-overline">Latest News</span>
      <h2>From Our <em style="font-style:normal;color:var(--accent)">Blog</em></h2>
      <div class="nm-divider"></div>
    </div>

    <div class="row g-4">
      <?php if(empty($latestPosts)): ?>
        <?php
        $demoPosts = [
          ['title'=>'The Art of Cinematic Storytelling in Documentary Film','excerpt'=>'How we approach visual storytelling at Nass Media World.','category'=>'Documentary','img'=>'https://images.unsplash.com/photo-1485846234645-a62644f84728?w=600&q=80','date'=>'Feb 20, 2026'],
          ['title'=>'5 Essential Camera Settings Every Videographer Should Master','excerpt'=>'Master these 5 settings to immediately improve your video quality.','category'=>'Tips & Tutorials','img'=>'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=600&q=80','date'=>'Feb 15, 2026'],
          ['title'=>'Behind the Scenes: Shooting "Echoes of the Sahel"','excerpt'=>'Discover the challenges of filming across the Sahel region.','category'=>'Behind the Scenes','img'=>'https://images.unsplash.com/photo-1590004953392-6f270e4f5b54?w=600&q=80','date'=>'Feb 8, 2026'],
        ];
        foreach($demoPosts as $post): ?>
        <div class="col-md-4 nm-reveal">
          <div class="nm-blog-card">
            <div class="nm-blog-img">
              <img src="<?= $post['img'] ?>" alt="<?= $post['title'] ?>" loading="lazy">
            </div>
            <div class="nm-blog-body">
              <span class="nm-blog-category"><?= $post['category'] ?></span>
              <h3><?= $post['title'] ?></h3>
              <p><?= $post['excerpt'] ?></p>
              <div class="nm-blog-meta">
                <i class="bi bi-calendar3"></i> <?= $post['date'] ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach($latestPosts as $post): ?>
        <div class="col-md-4 nm-reveal">
          <a href="<?= BASE_URL ?>/blog-post.php?slug=<?= $post['slug'] ?>" class="text-decoration-none">
            <div class="nm-blog-card">
              <div class="nm-blog-img">
                <?php if($post['featured_image']): ?>
                <img src="<?= UPLOAD_URL . $post['featured_image'] ?>" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
                <?php else: ?>
                <div style="background:var(--bg-elevated);aspect-ratio:16/9;display:grid;place-items:center"><i class="bi bi-file-post" style="font-size:2rem;color:var(--text-muted)"></i></div>
                <?php endif; ?>
              </div>
              <div class="nm-blog-body">
                <span class="nm-blog-category"><?= htmlspecialchars($post['category_name'] ?? 'News') ?></span>
                <h3><?= htmlspecialchars($post['title']) ?></h3>
                <p><?= htmlspecialchars($post['excerpt']) ?></p>
                <div class="nm-blog-meta">
                  <i class="bi bi-calendar3"></i> <?= niceDate($post['created_at']) ?>
                </div>
              </div>
            </div>
          </a>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="text-center mt-5 nm-reveal">
      <a href="<?= BASE_URL ?>/blog.php" class="btn btn-outline-nm btn-lg">
        All Articles <i class="bi bi-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════
  CTA BANNER
═══════════════════════════════════════════════════ -->
<section style="background:linear-gradient(135deg,#0d0000 0%,rgba(229,9,20,0.12) 50%,#0d0000 100%);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:5rem 0;position:relative;overflow:hidden">
  <div style="position:absolute;top:-50%;right:-5%;width:500px;height:500px;background:radial-gradient(circle,rgba(229,9,20,0.08) 0%,transparent 70%);pointer-events:none"></div>
  <div class="container text-center nm-reveal">
    <span style="font-size:0.75rem;font-weight:700;letter-spacing:4px;text-transform:uppercase;color:var(--accent)">Ready to Start?</span>
    <h2 style="font-size:clamp(2rem,4vw,3rem);font-weight:900;margin:1rem 0">Let's tell your story <em style="font-style:normal;color:var(--accent)">together.</em></h2>
    <p style="color:var(--text-secondary);max-width:480px;margin:0 auto 2.5rem;font-size:1.05rem">
      From documentary films to training programs, we bring vision, craft, and passion to every project.
    </p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="<?= BASE_URL ?>/contact.php" class="btn btn-nm-primary btn-lg">
        Book a Service <i class="bi bi-arrow-right ms-2"></i>
      </a>
      <a href="<?= BASE_URL ?>/portfolio.php" class="btn btn-outline-nm btn-lg">
        View Portfolio
      </a>
    </div>
  </div>
</section>

<!-- ── LIGHTBOX MODAL ─────────────────────────────────── -->
<div class="modal fade nm-lightbox" id="nm-lightbox-modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="nm-lightbox-title"></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0">
        <video id="nm-lightbox-video" controls class="d-none" style="width:100%;max-height:70vh"></video>
        <img id="nm-lightbox-img" class="d-none" style="width:100%;max-height:80vh;object-fit:contain">
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
