<?php
$settings = getSettings();
?>
<!-- ── FOOTER ─────────────────────────────────────────── -->
<footer class="nm-footer">
  <div class="container">
    <div class="row g-5">

      <!-- Brand col -->
      <div class="col-lg-4">
        <div class="nm-footer-brand mb-3">NASS<span>MEDIA</span> <small style="font-size:0.8rem;font-weight:400;color:var(--text-muted)">World</small></div>
        <p class="mb-4" style="max-width:300px"><?= htmlspecialchars($settings['site_tagline'] ?? SITE_TAGLINE) ?> Based in Nigeria, telling African stories to the world.</p>
        <div class="nm-social-links">
          <a href="<?= htmlspecialchars($settings['social_facebook'] ?? '#') ?>" target="_blank" title="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="<?= htmlspecialchars($settings['social_twitter'] ?? '#') ?>" target="_blank" title="Twitter/X"><i class="bi bi-twitter-x"></i></a>
          <a href="<?= htmlspecialchars($settings['social_instagram'] ?? '#') ?>" target="_blank" title="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="<?= htmlspecialchars($settings['social_youtube'] ?? '#') ?>" target="_blank" title="YouTube"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

      <!-- Services col -->
      <div class="col-6 col-lg-2">
        <h5>Services</h5>
        <ul class="nm-footer-links">
          <li><a href="<?= BASE_URL ?>/service-detail.php?slug=documentary-filmmaking">Documentary</a></li>
          <li><a href="<?= BASE_URL ?>/service-detail.php?slug=media-production">Media Production</a></li>
          <li><a href="<?= BASE_URL ?>/service-detail.php?slug=photography">Photography</a></li>
          <li><a href="<?= BASE_URL ?>/service-detail.php?slug=drone-coverage">Drone Coverage</a></li>
          <li><a href="<?= BASE_URL ?>/service-detail.php?slug=livestreaming">Livestreaming</a></li>
          <li><a href="<?= BASE_URL ?>/service-detail.php?slug=media-training">Media Training</a></li>
        </ul>
      </div>

      <!-- Links col -->
      <div class="col-6 col-lg-2">
        <h5>Company</h5>
        <ul class="nm-footer-links">
          <li><a href="<?= BASE_URL ?>/about.php">About Us</a></li>
          <li><a href="<?= BASE_URL ?>/films.php">Film Production</a></li>
          <li><a href="<?= BASE_URL ?>/portfolio.php">Portfolio</a></li>
          <li><a href="<?= BASE_URL ?>/training.php">Training</a></li>
          <li><a href="<?= BASE_URL ?>/blog.php">Blog & News</a></li>
          <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
        </ul>
      </div>

      <!-- Contact col -->
      <div class="col-lg-4">
        <h5>Get In Touch</h5>
        <ul class="nm-footer-links">
          <?php if(!empty($settings['site_address'])): ?>
          <li style="display:flex;gap:8px;align-items:flex-start">
            <i class="bi bi-geo-alt" style="color:var(--accent);margin-top:2px;flex-shrink:0"></i>
            <span style="color:var(--text-secondary)"><?= htmlspecialchars($settings['site_address']) ?></span>
          </li>
          <?php endif; ?>
          <?php if(!empty($settings['site_phone'])): ?>
          <li style="display:flex;gap:8px;align-items:center">
            <i class="bi bi-telephone" style="color:var(--accent)"></i>
            <a href="tel:<?= $settings['site_phone'] ?>"><?= htmlspecialchars($settings['site_phone']) ?></a>
          </li>
          <?php endif; ?>
          <?php if(!empty($settings['site_email'])): ?>
          <li style="display:flex;gap:8px;align-items:center">
            <i class="bi bi-envelope" style="color:var(--accent)"></i>
            <a href="mailto:<?= $settings['site_email'] ?>"><?= htmlspecialchars($settings['site_email']) ?></a>
          </li>
          <?php endif; ?>
        </ul>
        <?php if(!empty($settings['site_whatsapp'])): ?>
        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $settings['site_whatsapp']) ?>" target="_blank"
           class="btn btn-whatsapp btn-sm mt-3">
          <i class="bi bi-whatsapp"></i> WhatsApp Us
        </a>
        <?php endif; ?>
      </div>

    </div>

    <div class="nm-footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($settings['site_name'] ?? SITE_NAME) ?>. All rights reserved.</p>
      <p>Crafted with <span style="color:var(--accent)">&hearts;</span> in Nigeria</p>
    </div>
  </div>
</footer>
<!-- ── END FOOTER ─────────────────────────────────────── -->

<!-- Toast container -->
<div id="nm-toast-container"></div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Main JS -->
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<?php if(isset($extraJs)) echo $extraJs; ?>
</body>
</html>
