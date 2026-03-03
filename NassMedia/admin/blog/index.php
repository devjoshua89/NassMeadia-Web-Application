<?php
$pageTitle  = 'Blog Posts';
$activePage = 'blog';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Handle delete
if (isset($_GET['delete']) && hasRole(['super_admin','editor'])) {
    $delId = intval($_GET['delete']);
    $conn->query("DELETE FROM blog_posts WHERE id=$delId");
    logActivity('delete_post', "Post ID: $delId");
    header('Location: index.php?msg=deleted'); exit;
}

$search = sanitize($_GET['q'] ?? '');
$status = sanitize($_GET['status'] ?? 'all');

$where = '1=1';
if ($search) $where .= " AND (p.title LIKE '%$search%' OR p.content LIKE '%$search%')";
if ($status !== 'all') $where .= " AND p.status='$status'";

$posts = $conn->query("SELECT p.*, a.name as author_name FROM blog_posts p LEFT JOIN admins a ON p.author_id=a.id WHERE $where ORDER BY p.created_at DESC")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-file-text me-2" style="color:var(--accent)"></i>Blog / News</h1>
  <a href="<?=BASE_URL?>/admin/blog/create.php" class="btn btn-nm-primary">
    <i class="bi bi-plus-lg me-2"></i>New Post
  </a>
</div>

<!-- Filters -->
<div class="nm-admin-panel mb-4">
  <div class="nm-admin-panel-body" style="padding:1rem 1.25rem">
    <form method="GET" class="d-flex gap-2 flex-wrap align-items-end nm-auto-search">
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Search</label>
        <input type="text" class="form-control form-control-sm" name="q" placeholder="Search posts…" value="<?=htmlspecialchars($search)?>" autofocus onfocus="var val=this.value; this.value=''; this.value=val;">
      </div>
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Status</label>
        <select class="form-select form-select-sm" name="status">
          <option value="all" <?=$status==='all'?'selected':''?>>All Status</option>
          <option value="published" <?=$status==='published'?'selected':''?>>Published</option>
          <option value="draft" <?=$status==='draft'?'selected':''?>>Draft</option>
        </select>
      </div>
      <?php if($search||$status!=='all'): ?><a href="<?=BASE_URL?>/admin/blog/index.php" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
    </form>
  </div>
</div>

<div class="nm-admin-panel">
  <div style="overflow-x:auto">
    <table class="table mb-0">
      <thead>
        <tr>
          <th style="width:80px">Img</th>
          <th>Post Title</th>
          <th>Author</th>
          <th>Status</th>
          <th>Views</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($posts)): ?>
        <tr><td colspan="7" class="text-center py-5" style="color:var(--text-muted)">No posts found.</td></tr>
        <?php else: foreach($posts as $p): ?>
        <tr>
          <td data-label="Img">
            <?php if($p['featured_image']): ?>
            <img src="<?=UPLOAD_URL.$p['featured_image']?>" style="width:60px;height:40px;object-fit:cover;border-radius:var(--radius-sm)">
            <?php else: ?>
            <div style="width:60px;height:40px;background:var(--bg-elevated);border-radius:var(--radius-sm)"></div>
            <?php endif; ?>
          </td>
          <td data-label="Title" style="font-weight:600;color:var(--text-primary)"><?=htmlspecialchars($p['title'])?></td>
          <td data-label="Author" style="font-size:0.85rem;color:var(--text-secondary)"><?=htmlspecialchars($p['author_name'] ?? 'System')?></td>
          <td data-label="Status"><span class="nm-status nm-status-<?=$p['status']?>"><?=ucfirst($p['status'])?></span></td>
          <td data-label="Views" style="color:var(--text-muted);font-size:0.85rem"><?=number_format($p['views'] ?? 0)?></td>
          <td data-label="Date" style="color:var(--text-muted);font-size:0.8rem"><?=date('M j, Y', strtotime($p['created_at']))?></td>
          <td data-label="Actions">
            <div class="d-flex gap-1">
              <a href="edit.php?id=<?=$p['id']?>" class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i></a>
              <a href="<?=BASE_URL?>/blog-post.php?slug=<?=$p['slug']?>" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-eye"></i></a>
              <a href="?delete=<?=$p['id']?>" class="btn btn-ghost btn-sm text-danger" onclick="return confirm('Delete post?')"><i class="bi bi-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
