<?php
$pageTitle = 'Blog & News';
$metaDesc  = 'Read the latest news, insights, and stories from Nass Media World — Nigeria\'s premier media production company.';
require_once __DIR__ . '/includes/functions.php';

$search   = sanitize($_GET['q'] ?? '');
$catSlug  = sanitize($_GET['cat'] ?? '');
$page     = max(1, intval($_GET['page'] ?? 1));
$perPage  = 9;
$offset   = ($page - 1) * $perPage;

// Build query
$where = "bp.status='published'";
$params = [];
$types  = '';
if ($search) { $where .= " AND (bp.title LIKE ? OR bp.content LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; $types .= 'ss'; }
if ($catSlug) { $where .= " AND bc.slug=?"; $params[] = $catSlug; $types .= 's'; }

$totalSql = "SELECT COUNT(*) FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id=bc.id WHERE $where";
$postsSql  = "SELECT bp.*, bc.name as cat_name, bc.slug as cat_slug, a.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id=bc.id LEFT JOIN admins a ON bp.author_id=a.id WHERE $where ORDER BY bp.created_at DESC LIMIT $perPage OFFSET $offset";

if ($params) {
    $tstmt = $conn->prepare($totalSql); $tstmt->bind_param($types, ...$params); $tstmt->execute(); $total = $tstmt->get_result()->fetch_row()[0];
    $pstmt = $conn->prepare($postsSql); $pstmt->bind_param($types, ...$params); $pstmt->execute(); $posts = $pstmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $total = $conn->query($totalSql)->fetch_row()[0];
    $posts = $conn->query($postsSql)->fetch_all(MYSQLI_ASSOC);
}

$cats = $conn->query("SELECT bc.*,COUNT(bp.id) as cnt FROM blog_categories bc LEFT JOIN blog_posts bp ON bc.id=bp.category_id AND bp.status='published' GROUP BY bc.id ORDER BY cnt DESC")->fetch_all(MYSQLI_ASSOC);
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb"><li><a href="<?=BASE_URL?>">Home</a></li><li>Blog & News</li></ul>
    <h1>Blog & <em style="font-style:normal;color:var(--accent)">News</em></h1>
    <p>Stories, insights, and updates from the world of media production.</p>
  </div>
</section>

<section class="nm-section">
  <div class="container">
    <div class="row g-5">
      <!-- Posts -->
      <div class="col-lg-8">
        <!-- Search bar -->
        <form method="GET" class="mb-4 nm-reveal nm-auto-search">
          <div style="display:flex;gap:0.5rem">
            <input type="text" name="q" class="form-control" placeholder="Search articles…" value="<?=htmlspecialchars($search)?>" autofocus onfocus="var val=this.value; this.value=''; this.value=val;">
            <?php if($catSlug): ?><input type="hidden" name="cat" value="<?=htmlspecialchars($catSlug)?>">  <?php endif; ?>
          </div>
        </form>

        <?php if(empty($posts)): ?>
        <div class="nm-empty-state"><i class="bi bi-newspaper"></i><p>No articles found<?=$search?' for "'.$search.'"':''?>.</p></div>
        <?php else: ?>
        <div class="row g-4">
          <?php foreach($posts as $post): ?>
          <div class="col-md-6 nm-reveal">
            <a href="<?=BASE_URL?>/blog-post.php?slug=<?=$post['slug']?>" class="text-decoration-none">
              <div class="nm-blog-card">
                <div class="nm-blog-img">
                  <?php if($post['featured_image']): ?>
                  <img src="<?=UPLOAD_URL.$post['featured_image']?>" alt="<?=htmlspecialchars($post['title'])?>" loading="lazy">
                  <?php else: ?>
                  <div style="background:var(--bg-elevated);aspect-ratio:16/9;display:grid;place-items:center"><i class="bi bi-file-post" style="font-size:2.5rem;color:var(--text-muted)"></i></div>
                  <?php endif; ?>
                </div>
                <div class="nm-blog-body">
                  <?php if($post['cat_name']): ?><span class="nm-blog-category"><?=htmlspecialchars($post['cat_name'])?></span><?php endif; ?>
                  <h3><?=htmlspecialchars($post['title'])?></h3>
                  <p><?=htmlspecialchars($post['excerpt']??substr(strip_tags($post['content']),0,110))?>…</p>
                  <div class="nm-blog-meta">
                    <i class="bi bi-calendar3"></i><?=niceDate($post['created_at'])?>
                    <span style="margin-left:auto">Read more →</span>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="mt-4"><?=paginate($total,$perPage,$page,BASE_URL.'/blog.php'.($catSlug?'?cat='.$catSlug:''))?></div>
        <?php endif; ?>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <!-- Categories -->
        <div class="nm-form-wrap mb-4 nm-reveal">
          <h5 style="font-size:0.8rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:1.25rem">Categories</h5>
          <div style="display:flex;flex-direction:column;gap:0.5rem">
            <a href="<?=BASE_URL?>/blog.php" style="display:flex;justify-content:space-between;align-items:center;padding:0.5rem 0;border-bottom:1px solid var(--border);color:<?=$catSlug?'var(--text-secondary)':'var(--accent)'?>;text-decoration:none;font-size:0.875rem">
              All Articles <span class="nm-chip nm-chip-muted"><?=$total?></span>
            </a>
            <?php foreach($cats as $c): ?>
            <a href="<?=BASE_URL?>/blog.php?cat=<?=$c['slug']?>" style="display:flex;justify-content:space-between;align-items:center;padding:0.5rem 0;border-bottom:1px solid var(--border);color:<?=$catSlug===$c['slug']?'var(--accent)':'var(--text-secondary)'?>;text-decoration:none;font-size:0.875rem">
              <?=htmlspecialchars($c['name'])?> <span class="nm-chip nm-chip-muted"><?=$c['cnt']?></span>
            </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Newsletter -->
        <div class="nm-form-wrap nm-reveal" style="background:linear-gradient(135deg,rgba(229,9,20,0.08),transparent)">
          <h5 style="font-size:1rem;font-weight:700;margin-bottom:0.4rem">Stay Updated</h5>
          <p style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:1.25rem">Get the latest from Nass Media directly in your inbox.</p>
          <form onsubmit="showToast('Thank you for subscribing!','success');return false;">
            <div class="mb-2"><input type="email" class="form-control" placeholder="your@email.com" required></div>
            <button type="submit" class="btn btn-nm-primary w-100 btn-sm">Subscribe</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
