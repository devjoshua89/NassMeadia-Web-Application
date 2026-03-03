<?php
$pageTitle = 'Contact Us';
$metaDesc  = 'Get in touch with Nass Media World. Book a service, request a quote, or ask any questions about our media production and training programs.';
require_once __DIR__ . '/includes/functions.php';
$settings = getSettings();

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone   = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
        if ($stmt->execute()) $success = 'Your message has been sent! We\'ll get back to you within 24 hours.';
        else $error = 'Something went wrong. Please try again.';
    }
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb"><li><a href="<?=BASE_URL?>">Home</a></li><li>Contact</li></ul>
    <h1>Get In <em style="font-style:normal;color:var(--accent)">Touch</em></h1>
    <p>Book a service, request a quote, or just say hello. We respond within 24 hours.</p>
  </div>
</section>

<section class="nm-section">
  <div class="container">
    <div class="row g-5">
      <!-- Contact Info -->
      <div class="col-lg-4 nm-reveal">
        <h3 style="font-size:1.25rem;font-weight:700;margin-bottom:2rem">Contact Information</h3>

        <?php if(!empty($settings['site_address'])): ?>
        <div class="nm-contact-info-item">
          <div class="nm-contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <div>
            <p style="font-size:0.8rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.25rem">Address</p>
            <p style="color:var(--text-secondary);margin:0"><?=htmlspecialchars($settings['site_address'])?></p>
          </div>
        </div>
        <?php endif; ?>

        <?php if(!empty($settings['site_phone'])): ?>
        <div class="nm-contact-info-item">
          <div class="nm-contact-info-icon"><i class="bi bi-telephone-fill"></i></div>
          <div>
            <p style="font-size:0.8rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.25rem">Phone</p>
            <a href="tel:<?=htmlspecialchars($settings['site_phone'])?>" style="color:var(--text-secondary)"><?=htmlspecialchars($settings['site_phone'])?></a>
          </div>
        </div>
        <?php endif; ?>

        <?php if(!empty($settings['site_email'])): ?>
        <div class="nm-contact-info-item">
          <div class="nm-contact-info-icon"><i class="bi bi-envelope-fill"></i></div>
          <div>
            <p style="font-size:0.8rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.25rem">Email</p>
            <a href="mailto:<?=htmlspecialchars($settings['site_email'])?>" style="color:var(--text-secondary)"><?=htmlspecialchars($settings['site_email'])?></a>
          </div>
        </div>
        <?php endif; ?>

        <?php if(!empty($settings['site_whatsapp'])): ?>
        <div class="nm-contact-info-item">
          <div class="nm-contact-info-icon" style="background:rgba(37,211,102,0.1);border-color:rgba(37,211,102,0.3);color:#25D366">
            <i class="bi bi-whatsapp"></i>
          </div>
          <div>
            <p style="font-size:0.8rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:0.35rem">WhatsApp</p>
            <a href="https://wa.me/<?=preg_replace('/[^0-9]/','',$settings['site_whatsapp'])?>" target="_blank" class="btn btn-whatsapp btn-sm">
              <i class="bi bi-whatsapp"></i> Chat on WhatsApp
            </a>
          </div>
        </div>
        <?php endif; ?>

        <!-- Social links -->
        <div style="margin-top:2rem;padding-top:2rem;border-top:1px solid var(--border)">
          <p style="font-size:0.8rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:1rem">Follow Us</p>
          <div class="nm-social-links">
            <a href="<?=htmlspecialchars($settings['social_facebook']??'#')?>" target="_blank"><i class="bi bi-facebook"></i></a>
            <a href="<?=htmlspecialchars($settings['social_twitter']??'#')?>" target="_blank"><i class="bi bi-twitter-x"></i></a>
            <a href="<?=htmlspecialchars($settings['social_instagram']??'#')?>" target="_blank"><i class="bi bi-instagram"></i></a>
            <a href="<?=htmlspecialchars($settings['social_youtube']??'#')?>" target="_blank"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8 nm-reveal">
        <div class="nm-form-wrap">
          <h3 style="font-size:1.25rem;font-weight:700;margin-bottom:0.5rem">Send a Message</h3>
          <p style="color:var(--text-secondary);margin-bottom:2rem">Fill in the form and we'll get back to you shortly.</p>

          <?php if($success): ?>
          <div class="alert alert-success mb-4"><i class="bi bi-check-circle me-2"></i><?=htmlspecialchars($success)?></div>
          <?php elseif($error): ?>
          <div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle me-2"></i><?=htmlspecialchars($error)?></div>
          <?php endif; ?>

          <form method="POST" id="contact-form">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input type="text" class="form-control" name="name" required placeholder="Your full name"
                       value="<?=htmlspecialchars($_POST['name']??'')?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address *</label>
                <input type="email" class="form-control" name="email" required placeholder="your@email.com"
                       value="<?=htmlspecialchars($_POST['email']??'')?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="tel" class="form-control" name="phone" placeholder="+234..."
                       value="<?=htmlspecialchars($_POST['phone']??'')?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Subject</label>
                <select class="form-select" name="subject">
                  <option value="">Select subject</option>
                  <option <?=($_POST['subject']??'')==='Documentary Filmmaking'?'selected':''?>>Documentary Filmmaking</option>
                  <option <?=($_POST['subject']??'')==='Photography'?'selected':''?>>Photography</option>
                  <option <?=($_POST['subject']??'')==='Drone Coverage'?'selected':''?>>Drone Coverage</option>
                  <option <?=($_POST['subject']??'')==='Media Training'?'selected':''?>>Media Training</option>
                  <option <?=($_POST['subject']??'')==='Other'?'selected':''?>>Other</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Message *</label>
                <textarea class="form-control" name="message" rows="5" required
                          placeholder="Tell us about your project or enquiry…"><?=htmlspecialchars($_POST['message']??'')?></textarea>
              </div>
              <div class="col-12 d-flex gap-3 flex-wrap">
                <button type="submit" class="btn btn-nm-primary btn-lg">
                  <i class="bi bi-send me-2"></i>Send Message
                </button>
                <a href="tel:<?=htmlspecialchars($settings['site_phone']??'')?>" class="btn btn-outline-nm btn-lg">
                  <i class="bi bi-telephone me-2"></i>Call Us
                </a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Map -->
    <div class="mt-5 nm-reveal">
      <div class="nm-map-wrap">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d125746.401426362!2d8.815777421115854!3d9.885623879294248!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10f00ec9a48d8869%3A0x6d90d3d5f3f01962!2sJos%2C+Plateau!5e0!3m2!1sen!2sng!4v1710000000000!5m2!1sen!2sng"
          width="100%" height="380" style="border:0" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade" title="Nass Media World Location in Jos">
        </iframe>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
