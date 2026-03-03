<?php
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: ' . BASE_URL . '/training.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM trainings WHERE slug=? AND visible=1 LIMIT 1");
$stmt->bind_param('s', $slug);
$stmt->execute();
$training = $stmt->get_result()->fetch_assoc();
if (!$training) { header('Location: ' . BASE_URL . '/training.php'); exit; }

$pageTitle = htmlspecialchars($training['title']);
$metaDesc  = htmlspecialchars(substr(strip_tags($training['description']), 0, 155));

// Handle form submission
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name  = sanitize($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone = sanitize($_POST['phone'] ?? '');
    $msg   = sanitize($_POST['message'] ?? '');

    if (!$name || !$email || !$phone) {
        $error = 'Please fill all required fields.';
    } else {
        $ins = $conn->prepare("INSERT INTO training_registrations (training_id,participant_name,email,phone,message) VALUES (?,?,?,?,?)");
        $ins->bind_param('issss', $training['id'], $name, $email, $phone, $msg);
        if ($ins->execute()) $success = 'Registration successful! We will contact you shortly.';
        else $error = 'Something went wrong. Please try again.';
    }
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb"><li><a href="<?=BASE_URL?>">Home</a></li><li><a href="<?=BASE_URL?>/training.php">Training</a></li><li><?=htmlspecialchars($training['title'])?></li></ul>
    <h1><?=htmlspecialchars($training['title'])?></h1>
    <div style="display:flex;gap:1.5rem;margin-top:1rem;flex-wrap:wrap">
      <?php if($training['duration']): ?><span style="color:var(--text-muted);font-size:0.9rem"><i class="bi bi-clock me-1" style="color:var(--accent)"></i><?=htmlspecialchars($training['duration'])?></span><?php endif; ?>
      <?php if($training['fee']): ?><span style="color:var(--text-muted);font-size:0.9rem"><i class="bi bi-tag me-1" style="color:var(--accent)"></i><?=htmlspecialchars($training['fee'])?></span><?php endif; ?>
    </div>
  </div>
</section>

<section class="nm-section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-7 nm-reveal">
        <?php if($training['image']): ?>
        <img src="<?=UPLOAD_URL.$training['image']?>" alt="<?=htmlspecialchars($training['title'])?>"
             style="width:100%;border-radius:var(--radius-xl);aspect-ratio:16/9;object-fit:cover;margin-bottom:2rem">
        <?php endif; ?>
        <div class="nm-post-content">
          <?= nl2br(htmlspecialchars($training['description'])) ?>
        </div>
      </div>

      <!-- Registration form -->
      <div class="col-lg-5 nm-reveal">
        <div class="nm-form-wrap" style="position:sticky;top:90px">
          <h4 style="font-size:1.15rem;font-weight:700;margin-bottom:0.25rem">
            <i class="bi bi-mortarboard me-2" style="color:var(--accent)"></i>Register for this Program
          </h4>
          <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:1.5rem">Fill out the form below and we'll confirm your spot.</p>

          <?php if($success): ?>
          <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?=$success?></div>
          <?php elseif($error): ?>
          <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?=$error?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Full Name *</label>
              <input type="text" class="form-control" name="name" required placeholder="Your name">
            </div>
            <div class="mb-3">
              <label class="form-label">Email Address *</label>
              <input type="email" class="form-control" name="email" required placeholder="your@email.com">
            </div>
            <div class="mb-3">
              <label class="form-label">Phone Number *</label>
              <input type="tel" class="form-control" name="phone" required placeholder="+234...">
            </div>
            <div class="mb-4">
              <label class="form-label">Message / Questions</label>
              <textarea class="form-control" name="message" rows="3" placeholder="Any questions or comments…"></textarea>
            </div>
            <button type="submit" name="register" class="btn btn-nm-primary w-100 btn-lg">
              <i class="bi bi-send me-2"></i>Register Now
            </button>
          </form>

          <div style="text-align:center;margin-top:1.25rem">
            <p style="font-size:0.8rem;color:var(--text-muted)">Or reach us directly on WhatsApp</p>
            <a href="<?=htmlspecialchars('https://wa.me/'.preg_replace('/[^0-9]', '', getSetting('site_whatsapp','')))?>" target="_blank" class="btn btn-whatsapp btn-sm">
              <i class="bi bi-whatsapp"></i> WhatsApp Us
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
