<?php
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: ' . BASE_URL . '/portfolio.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM portfolio_projects WHERE slug = ? LIMIT 1");
$stmt->bind_param('s', $slug);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();
if (!$project) { header('Location: ' . BASE_URL . '/portfolio.php'); exit; }

// Get media
$mstmt = $conn->prepare("SELECT * FROM portfolio_media WHERE project_id = ? ORDER BY order_index ASC");
$mstmt->bind_param('i', $project['id']);
$mstmt->execute();
$media = $mstmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Find first video for the main player if primary video_url is empty
$featuredVideo = null;
if (empty($project['video_url'])) {
    foreach($media as $m) {
        if($m['media_type'] === 'video') {
            $featuredVideo = $m;
            break;
        }
    }
}

$pageTitle = htmlspecialchars($project['title']);
$metaDesc  = htmlspecialchars(substr(strip_tags($project['description']), 0, 155));
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb">
      <li><a href="<?=BASE_URL?>">Home</a></li>
      <li><a href="<?=BASE_URL?>/portfolio.php">Portfolio</a></li>
      <li><?=htmlspecialchars($project['title'])?></li>
    </ul>
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:0.75rem">
      <span class="nm-chip nm-chip-accent"><?=ucfirst($project['category'])?></span>
      <?php if($project['product_line'] === 'happily_together'): ?>
        <span class="nm-chip" style="background:#4ade80; color:#000;">Happily Together</span>
      <?php elseif($project['product_line'] === 'happily_together_studios'): ?>
        <span class="nm-chip" style="background:var(--accent); color:#fff;">Happily Together Studios</span>
      <?php endif; ?>
      <?php if($project['year']): ?><span style="font-size:0.85rem;color:var(--text-muted)"><?=$project['year']?></span><?php endif; ?>
    </div>
    <h1><?=htmlspecialchars($project['title'])?></h1>
    <?php if($project['client']): ?><p>Client: <strong style="color:var(--text-primary)"><?=htmlspecialchars($project['client'])?></strong></p><?php endif; ?>
  </div>
</section>

<section class="nm-section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <!-- Main Media Player/Thumbnail -->
        <div class="nm-reveal mb-5">
          <?php if(!empty($project['video_url'])): ?>
            <?php 
              $embedUrl = getYoutubeEmbedUrl($project['video_url']); 
              if($embedUrl):
            ?>
              <div class="nm-video-container" style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:var(--radius-xl);box-shadow:var(--shadow-lg)">
                <iframe src="<?=$embedUrl?>" frameborder="0" allowfullscreen 
                        style="position:absolute;top:0;left:0;width:100%;height:100%"></iframe>
              </div>
            <?php else: ?>
              <video controls style="width:100%;border-radius:var(--radius-xl);box-shadow:var(--shadow-lg)">
                <source src="<?= (strpos($project['video_url'], 'http') === 0) ? $project['video_url'] : UPLOAD_URL . $project['video_url'] ?>" type="video/mp4">
              </video>
            <?php endif; ?>
          <?php elseif($featuredVideo): ?>
            <?php 
              $embedUrl = getYoutubeEmbedUrl($featuredVideo['file_path']); 
              if($embedUrl):
            ?>
              <div class="nm-video-container" style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:var(--radius-xl);box-shadow:var(--shadow-lg)">
                <iframe src="<?=$embedUrl?>" frameborder="0" allowfullscreen 
                        style="position:absolute;top:0;left:0;width:100%;height:100%"></iframe>
              </div>
            <?php else: ?>
              <video controls style="width:100%;border-radius:var(--radius-xl);box-shadow:var(--shadow-lg)">
                <source src="<?=UPLOAD_URL.$featuredVideo['file_path']?>" type="video/mp4">
              </video>
            <?php endif; ?>
          <?php elseif($project['thumbnail']): ?>
            <?php $thumbUrl = (strpos($project['thumbnail'], 'http') === 0) ? $project['thumbnail'] : UPLOAD_URL . $project['thumbnail']; ?>
            <img src="<?= $thumbUrl ?>" alt="<?=htmlspecialchars($project['title'])?>"
                 style="width:100%;border-radius:var(--radius-xl);aspect-ratio:16/9;object-fit:cover;box-shadow:var(--shadow-lg)">
          <?php endif; ?>
        </div>

        <!-- Description -->
        <div class="nm-post-content">
          <?= $project['description'] ? nl2br(htmlspecialchars($project['description'])) : '<p>Project details coming soon.</p>' ?>
        </div>

        <!-- Media Gallery -->
        <?php if(!empty($media)): ?>
        <hr style="border-color:var(--border);margin:2.5rem 0">
        <h3 style="margin-bottom:1.5rem;font-size:1.25rem">Project Gallery</h3>
        <div class="row g-3">
          <?php foreach($media as $m): ?>
          <div class="col-6 col-md-4">
            <?php 
              $isYoutube = (strpos($m['file_path'], 'youtube.com') !== false || strpos($m['file_path'], 'youtu.be') !== false);
              $mediaSrc = $isYoutube ? $m['file_path'] : UPLOAD_URL . $m['file_path'];
              $posterUrl = !empty($m['thumbnail_path']) ? (strpos($m['thumbnail_path'], 'http') === 0 ? $m['thumbnail_path'] : UPLOAD_URL . $m['thumbnail_path']) : '';
            ?>
            <div class="nm-media-card" data-lightbox data-type="<?=$m['media_type']?>"
                 data-src="<?=$mediaSrc?>"
                 data-poster="<?=$posterUrl?>"
                 data-title="<?=htmlspecialchars($m['caption']??'')?>">
              <div class="nm-media-thumb nm-aspect-1-1">
                <?php if($m['media_type']==='video'): ?>
                  <?php if($posterUrl): ?>
                    <img src="<?=$posterUrl?>" alt="video" loading="lazy">
                  <?php else: ?>
                    <div style="background:var(--bg-elevated);width:100%;height:100%;display:grid;place-items:center"><i class="bi bi-play-circle-fill" style="font-size:3rem;color:var(--accent)"></i></div>
                  <?php endif; ?>
                  <div class="nm-play-icon"><i class="bi bi-play-fill"></i></div>
                <?php else: ?>
                  <?php $imgUrl = (strpos($m['file_path'], 'http') === 0) ? $m['file_path'] : UPLOAD_URL . $m['file_path']; ?>
                  <img src="<?=$imgUrl?>" alt="<?=htmlspecialchars($m['caption']??'')?>" loading="lazy">
                <?php endif; ?>
                <div class="nm-media-overlay"></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <div class="nm-form-wrap mb-4 nm-reveal">
          <h5 style="font-size:0.8rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:1.25rem">Project Details</h5>
          <dl style="display:grid;gap:0.75rem">
            <?php if($project['category']): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border);padding-bottom:0.5rem">
              <dt style="font-size:0.8rem;color:var(--text-muted);font-weight:500">Category</dt>
              <dd style="margin:0"><span class="nm-chip nm-chip-muted"><?=ucfirst($project['category'])?></span></dd>
            </div>
            <?php endif; ?>
            <?php if($project['client']): ?>
            <div style="display:flex;justify-content:space-between;border-bottom:1px solid var(--border);padding-bottom:0.5rem">
              <dt style="font-size:0.8rem;color:var(--text-muted);font-weight:500">Client</dt>
              <dd style="margin:0;font-size:0.875rem;color:var(--text-secondary)"><?=htmlspecialchars($project['client'])?></dd>
            </div>
            <?php endif; ?>
            <?php if($project['year']): ?>
            <div style="display:flex;justify-content:space-between">
              <dt style="font-size:0.8rem;color:var(--text-muted);font-weight:500">Year</dt>
              <dd style="margin:0;font-size:0.875rem;color:var(--text-secondary)"><?=$project['year']?></dd>
            </div>
            <?php endif; ?>
          </dl>
        </div>

        <div class="nm-form-wrap nm-reveal">
          <h5 style="font-size:1rem;font-weight:700;margin-bottom:0.5rem">Like what you see?</h5>
          <p style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:1.25rem">Let's work together on your next project.</p>
          <a href="<?=BASE_URL?>/contact.php" class="btn btn-nm-primary w-100">Book a Service <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Lightbox -->
<div class="modal fade nm-lightbox" id="nm-lightbox-modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="nm-lightbox-title"></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0">
        <div id="nm-lightbox-yt-container" class="d-none" style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden">
          <iframe id="nm-lightbox-yt" src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen
                  style="position:absolute;top:0;left:0;width:100%;height:100%"></iframe>
        </div>
        <video id="nm-lightbox-video" controls class="d-none" style="width:100%"></video>
        <img id="nm-lightbox-img" class="d-none" style="width:100%;max-height:80vh;object-fit:contain">
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
