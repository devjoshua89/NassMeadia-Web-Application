<?php
$pageTitle = 'Portfolio';
$metaDesc  = 'Browse Nass Media World\'s portfolio of documentary films, photography, drone coverage, events, and cinematic productions.';
require_once __DIR__ . '/includes/functions.php';

// Category filter
$cat = sanitize($_GET['cat'] ?? 'all');
$validCats = ['all','documentary','photography','drone','films','events'];
if (!in_array($cat, $validCats)) $cat = 'all';

$search = sanitize($_GET['q'] ?? '');

$page    = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;
$offset  = ($page - 1) * $perPage;

// Build Query
$where = "1=1";
$params = [];
$types = "";

if ($cat !== 'all') {
    $where .= " AND category = ?";
    $params[] = $cat;
    $types .= "s";
}

if ($search) {
    $where .= " AND (title LIKE ? OR client LIKE ? OR description LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "sss";
}

// Get Total
$totalResStmt = $conn->prepare("SELECT COUNT(*) FROM portfolio_projects WHERE $where");
if (!empty($params)) {
    $totalResStmt->bind_param($types, ...$params);
}
$totalResStmt->execute();
$total = $totalResStmt->get_result()->fetch_row()[0] ?? 0;

// Get Projects
$stmt = $conn->prepare("SELECT * FROM portfolio_projects WHERE $where ORDER BY order_num ASC, created_at DESC LIMIT ? OFFSET ?");
$params[] = $perPage;
$params[] = $offset;
$types .= "ii";
$stmt->bind_param($types, ...$params);
$stmt->execute();
$projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb"><li><a href="<?=BASE_URL?>">Home</a></li><li>Portfolio</li></ul>
    <h1>Our <em style="font-style:normal;color:var(--accent)">Portfolio</em></h1>
    <p>A collection of our finest cinematic and visual storytelling work.</p>
  </div>
</section>

<section class="nm-section">
  <div class="container">
    <div class="row align-items-center mb-5 nm-reveal">
      <div class="col-md-6">
        <!-- Filter tabs -->
        <div class="nm-filter-tabs mb-md-0">
          <?php
          $filters = ['all'=>'All Work','documentary'=>'Documentary','photography'=>'Photography','drone'=>'Drone','films'=>'Films','events'=>'Events'];
          foreach($filters as $key=>$label): ?>
          <a href="<?=BASE_URL?>/portfolio.php?cat=<?=$key?><?= $search ? '&q='.urlencode($search) : '' ?>"
             class="nm-filter-btn <?= $cat===$key?'active':'' ?>">
            <?=$label?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-md-6">
        <!-- Search bar -->
        <form method="GET" class="nm-auto-search d-flex justify-content-md-end">
          <div style="position:relative; width:100%; max-width:400px;">
            <i class="bi bi-search" style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:var(--text-muted)"></i>
            <input type="text" name="q" class="form-control" placeholder="Search projects…" value="<?=htmlspecialchars($search)?>" 
                   style="padding-left:2.5rem; background:var(--bg-elevated); border-color:var(--border)"
                   autofocus onfocus="var val=this.value; this.value=''; this.value=val;">
            <input type="hidden" name="cat" value="<?=htmlspecialchars($cat)?>">
          </div>
        </form>
      </div>
    </div>

    <!-- Grid -->
    <?php if(empty($projects)): ?>
    <div class="nm-empty-state"><i class="bi bi-images"></i><p>No projects found in this category.</p></div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach($projects as $proj): ?>
      <div class="col-sm-6 col-lg-4 nm-reveal" data-category="<?=$proj['category']?>">
        <a href="<?=BASE_URL?>/project-detail.php?slug=<?=$proj['slug']?>" class="text-decoration-none">
          <div class="nm-media-card">
            <div class="nm-media-thumb nm-aspect-16-9">
              <?php if($proj['thumbnail']): ?>
                <?php $thumbUrl = (strpos($proj['thumbnail'], 'http') === 0) ? $proj['thumbnail'] : UPLOAD_URL . $proj['thumbnail']; ?>
                <img src="<?= $thumbUrl ?>" alt="<?=htmlspecialchars($proj['title'])?>" loading="lazy">
              <?php else: ?>
                <div style="background:var(--bg-elevated);width:100%;height:100%;display:grid;place-items:center"><i class="bi bi-image" style="font-size:3rem;color:var(--text-muted)"></i></div>
              <?php endif; ?>
              <div class="nm-media-overlay"></div>
              <div class="nm-media-info">
                <span class="nm-chip nm-chip-accent"><?=ucfirst($proj['category'])?></span>
                <h3><?=htmlspecialchars($proj['title'])?></h3>
                <?php if($proj['client']): ?><p><?=htmlspecialchars($proj['client'])?></p><?php endif; ?>
              </div>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <!-- Pagination -->
    <div class="mt-5">
      <?= paginate($total, $perPage, $page, BASE_URL . '/portfolio.php?cat=' . $cat . ($search ? '&q='.urlencode($search) : '')) ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade nm-lightbox" id="nm-lightbox-modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="nm-lightbox-title"></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0">
        <video id="nm-lightbox-video" controls class="d-none" style="width:100%"></video>
        <img id="nm-lightbox-img" class="d-none" style="width:100%;max-height:80vh;object-fit:contain">
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
