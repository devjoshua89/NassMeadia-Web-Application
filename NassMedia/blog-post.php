<?php
require_once __DIR__ . '/includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: ' . BASE_URL . '/blog.php'); exit; }

$stmt = $conn->prepare("SELECT bp.*, bc.name as cat_name, bc.slug as cat_slug, a.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id=bc.id LEFT JOIN admins a ON bp.author_id=a.id WHERE bp.slug=? AND bp.status='published' LIMIT 1");
$stmt->bind_param('s', $slug);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) { header('Location: ' . BASE_URL . '/blog.php'); exit; }

// Increment views
$conn->query("UPDATE blog_posts SET views = views + 1 WHERE id = {$post['id']}");

// Related posts
$relStmt = $conn->prepare("SELECT id,title,slug,featured_image,created_at FROM blog_posts WHERE status='published' AND id != ? AND category_id = ? LIMIT 3");
$relStmt->bind_param('ii', $post['id'], $post['category_id']);
$relStmt->execute();
$related = $relStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = htmlspecialchars($post['title']);
$metaDesc  = htmlspecialchars($post['excerpt'] ?? substr(strip_tags($post['content']), 0, 155));
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb">
      <li><a href="<?=BASE_URL?>">Home</a></li>
      <li><a href="<?=BASE_URL?>/blog.php">Blog</a></li>
      <li><?=htmlspecialchars($post['title'])?></li>
    </ul>
    <?php if($post['cat_name']): ?><span style="font-size:0.75rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--accent);display:block;margin-bottom:0.75rem"><?=htmlspecialchars($post['cat_name'])?></span><?php endif; ?>
    <h1 style="max-width:800px"><?=htmlspecialchars($post['title'])?></h1>
    <div style="display:flex;gap:1.5rem;margin-top:1rem;flex-wrap:wrap">
      <?php if($post['author_name']): ?><span style="color:var(--text-muted);font-size:0.875rem"><i class="bi bi-person me-1"></i><?=htmlspecialchars($post['author_name'])?></span><?php endif; ?>
      <span style="color:var(--text-muted);font-size:0.875rem"><i class="bi bi-calendar3 me-1"></i><?=niceDate($post['created_at'])?></span>
      <span style="color:var(--text-muted);font-size:0.875rem"><i class="bi bi-eye me-1"></i><?=$post['views']?> views</span>
    </div>
  </div>
</section>

<section class="nm-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <!-- Featured image -->
        <?php if($post['featured_image']): ?>
        <img src="<?=UPLOAD_URL.$post['featured_image']?>" alt="<?=htmlspecialchars($post['title'])?>"
             style="width:100%;border-radius:var(--radius-xl);aspect-ratio:16/9;object-fit:cover;margin-bottom:2.5rem">
        <?php endif; ?>

        <!-- Post content -->
        <div class="nm-post-content nm-reveal">
          <?= $post['content'] ?>
        </div>

        <!-- Share -->
        <div style="border-top:1px solid var(--border);padding-top:2rem;margin-top:2.5rem" class="nm-reveal">
          <p style="font-size:0.8rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:1rem">Share this article</p>
          <div class="nm-share-buttons">
            <?php
            $shareUrl = urlencode(BASE_URL . '/blog-post.php?slug=' . $post['slug']);
            $shareTitle = urlencode($post['title']);
            ?>
            <a href="https://twitter.com/intent/tweet?url=<?=$shareUrl?>&text=<?=$shareTitle?>" target="_blank"
               class="nm-share-btn" style="background:rgba(29,161,242,0.1);color:#1da1f2;border:1px solid rgba(29,161,242,0.2)">
              <i class="bi bi-twitter-x"></i> Twitter
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?=$shareUrl?>" target="_blank"
               class="nm-share-btn" style="background:rgba(24,119,242,0.1);color:#1877f2;border:1px solid rgba(24,119,242,0.2)">
              <i class="bi bi-facebook"></i> Facebook
            </a>
            <a href="https://wa.me/?text=<?=$shareTitle?>%20<?=$shareUrl?>" target="_blank"
               class="nm-share-btn" style="background:rgba(37,211,102,0.1);color:#25D366;border:1px solid rgba(37,211,102,0.2)">
              <i class="bi bi-whatsapp"></i> WhatsApp
            </a>
            <a href="https://www.linkedin.com/shareArticle?url=<?=$shareUrl?>&title=<?=$shareTitle?>" target="_blank"
               class="nm-share-btn" style="background:rgba(10,102,194,0.1);color:#0a66c2;border:1px solid rgba(10,102,194,0.2)">
              <i class="bi bi-linkedin"></i> LinkedIn
            </a>
          </div>
        </div>

        <!-- Related posts -->
        <?php if(!empty($related)): ?>
        <div style="margin-top:3rem" class="nm-reveal">
          <h3 style="font-size:1.25rem;font-weight:700;margin-bottom:1.5rem">Related Articles</h3>
          <div class="row g-3">
            <?php foreach($related as $r): ?>
            <div class="col-md-4">
              <a href="<?=BASE_URL?>/blog-post.php?slug=<?=$r['slug']?>" class="text-decoration-none">
                <div class="nm-blog-card">
                  <div class="nm-blog-img">
                    <?php if($r['featured_image']): ?><img src="<?=UPLOAD_URL.$r['featured_image']?>" alt="<?=htmlspecialchars($r['title'])?>" loading="lazy"><?php else: ?><div style="background:var(--bg-elevated);aspect-ratio:16/9;display:grid;place-items:center"><i class="bi bi-file-post" style="font-size:2rem;color:var(--text-muted)"></i></div><?php endif; ?>
                  </div>
                  <div class="nm-blog-body">
                    <h3 style="font-size:0.9rem"><?=htmlspecialchars($r['title'])?></h3>
                    <div class="nm-blog-meta"><i class="bi bi-calendar3"></i><?=niceDate($r['created_at'])?></div>
                  </div>
                </div>
              </a>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
