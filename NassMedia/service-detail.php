<?php
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: ' . BASE_URL . '/services.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM services WHERE slug = ? AND visible = 1 LIMIT 1");
$stmt->bind_param('s', $slug);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();

if (!$service) { header('Location: ' . BASE_URL . '/services.php'); exit; }

$pageTitle = htmlspecialchars($service['title']);
$metaDesc  = htmlspecialchars($service['short_desc']);

// Related services
$stmt2 = $conn->prepare("SELECT id,title,slug,icon FROM services WHERE visible=1 AND id != ? ORDER BY order_num LIMIT 4");
$stmt2->bind_param('i', $service['id']);
$stmt2->execute();
$related = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb">
      <li><a href="<?=BASE_URL?>">Home</a></li>
      <li><a href="<?=BASE_URL?>/services.php">Services</a></li>
      <li><?=htmlspecialchars($service['title'])?></li>
    </ul>
    <div style="display:flex;align-items:center;gap:1.25rem;margin-bottom:1rem">
      <div style="width:60px;height:60px;background:var(--accent-glow);border:1px solid var(--border-accent);border-radius:var(--radius-md);display:grid;place-items:center;color:var(--accent);font-size:1.6rem;flex-shrink:0">
        <i class="bi bi-<?=htmlspecialchars($service['icon'])?>"></i>
      </div>
      <h1 style="margin:0"><?=htmlspecialchars($service['title'])?></h1>
    </div>
    <p><?=htmlspecialchars($service['short_desc'])?></p>
  </div>
</section>

<section class="nm-section">
  <div class="container">
    <div class="row g-5">
      <!-- Main content -->
      <div class="col-lg-8 nm-reveal">
        <?php if($service['image']): ?>
        <img src="<?=UPLOAD_URL.$service['image']?>" alt="<?=htmlspecialchars($service['title'])?>"
             style="width:100%;border-radius:var(--radius-xl);aspect-ratio:16/9;object-fit:cover;margin-bottom:2rem">
        <?php else: ?>
        <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-xl);aspect-ratio:16/9;display:grid;place-items:center;margin-bottom:2rem">
          <i class="bi bi-<?=htmlspecialchars($service['icon'])?>" style="font-size:5rem;color:var(--text-muted)"></i>
        </div>
        <?php endif; ?>

        <div class="nm-post-content">
          <?= $service['description'] ?? '<p>' . htmlspecialchars($service['short_desc']) . '</p>' ?>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <!-- Request form -->
        <div class="nm-form-wrap mb-4 nm-reveal">
          <h4 style="font-size:1.1rem;font-weight:700;margin-bottom:var(--space-3)">
            <i class="bi bi-calendar-check me-2" style="color:var(--accent)"></i>Request This Service
          </h4>
          <form class="nm-ajax-form" action="<?=BASE_URL?>/process/submit_request.php" method="POST">
            <input type="hidden" name="service_type" value="<?=htmlspecialchars($service['title'])?>">
            <div class="mb-3">
              <label class="form-label">Full Name *</label>
              <input type="text" class="form-control" name="name" required placeholder="Your name">
            </div>
            <div class="mb-3">
              <label class="form-label">Email *</label>
              <input type="email" class="form-control" name="email" required placeholder="your@email.com">
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="tel" class="form-control" name="phone" placeholder="+234...">
            </div>
            <div class="mb-3">
              <label class="form-label">Event Date</label>
              <input type="date" class="form-control" name="event_date">
            </div>
            <div class="mb-3">
              <label class="form-label">Location</label>
              <input type="text" class="form-control" name="location" placeholder="City, State">
            </div>
            <div class="mb-3">
              <label class="form-label">Budget Range</label>
              <select class="form-select" name="budget_range">
                <option value="">Select range</option>
                <option>Under ₦100,000</option>
                <option>₦100,000 – ₦500,000</option>
                <option>₦500,000 – ₦1,000,000</option>
                <option>Above ₦1,000,000</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="form-label">Message</label>
              <textarea class="form-control" name="message" rows="3" placeholder="Tell us about your project…"></textarea>
            </div>
            <button type="submit" class="btn btn-nm-primary w-100">
              <i class="bi bi-send me-2"></i>Submit Request
            </button>
          </form>
        </div>

        <!-- Other services -->
        <div class="nm-form-wrap nm-reveal">
          <h5 style="font-size:0.85rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:1rem">Other Services</h5>
          <?php foreach($related as $r): ?>
          <a href="<?=BASE_URL?>/service-detail.php?slug=<?=$r['slug']?>"
             style="display:flex;align-items:center;gap:0.75rem;padding:0.65rem 0;border-bottom:1px solid var(--border);text-decoration:none;transition:color var(--transition)" class="nm-link-hover">
            <i class="bi bi-<?=htmlspecialchars($r['icon'])?>" style="color:var(--accent);width:20px"></i>
            <span style="color:var(--text-secondary);font-size:0.9rem"><?=htmlspecialchars($r['title'])?></span>
            <i class="bi bi-arrow-right ms-auto" style="color:var(--text-muted);font-size:0.75rem"></i>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
