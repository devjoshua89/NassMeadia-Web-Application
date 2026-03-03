<?php
$pageTitle  = 'Edit Blog Post';
$activePage = 'blog';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) { header('Location: index.php'); exit; }

$error = '';
$admin = currentAdmin();

// Get categories
$categories = [];
$res = $conn->query("SELECT * FROM blog_categories ORDER BY name ASC");
if ($res) $categories = $res->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = sanitize($_POST['title'] ?? '');
    $slug     = generateSlug($title);
    $content  = $_POST['content'] ?? '';
    $excerpt  = sanitize($_POST['excerpt'] ?? '');
    $status   = sanitize($_POST['status'] ?? 'draft');
    $catId    = intval($_POST['category_id'] ?? 0);
    $pubAt    = ($status === 'published' && !$post['published_at']) ? date('Y-m-d H:i:s') : $post['published_at'];

    if (!$title || !$content) {
        $error = 'Title and content are required.';
    } else {
        $image = $post['featured_image'];
        if (!empty($_FILES['featured_image']['name'])) {
            $up = handleFileUpload($_FILES['featured_image'], 'blog');
            if ($up['success']) $image = $up['path'];
            else $error = $up['message'];
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE blog_posts SET title=?, slug=?, content=?, excerpt=?, featured_image=?, status=?, category_id=?, published_at=? WHERE id=?");
            $stmt->bind_param('ssssssisi', $title, $slug, $content, $excerpt, $image, $status, $catId, $pubAt, $id);
            
            if ($stmt->execute()) {
                logActivity('edit_post', "Post ID: $id - $title");
                header('Location: index.php?msg=updated'); exit;
            } else {
                $error = 'DB Error: ' . $conn->error;
            }
        }
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <div class="d-flex align-items-center gap-3">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h1>Edit Post</h1>
  </div>
</div>

<?php if($error): ?>
<div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle me-2"></i><?=$error?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="nm-reveal">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-body">
          <div class="mb-4">
            <label class="form-label">Post Title *</label>
            <input type="text" class="form-control form-control-lg" name="title" required value="<?=htmlspecialchars($post['title'])?>">
          </div>
          <div class="mb-4">
            <label class="form-label">Excerpt (Optional)</label>
            <textarea class="form-control" name="excerpt" rows="2"><?=htmlspecialchars($post['excerpt'])?></textarea>
          </div>
          <div class="mb-0">
            <label class="form-label">Content *</label>
            <textarea class="form-control" name="content" rows="20"><?=htmlspecialchars($post['content'])?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Publishing</div>
        <div class="nm-admin-panel-body">
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="draft" <?=$post['status']==='draft'?'selected':''?>>Draft</option>
              <option value="published" <?=$post['status']==='published'?'selected':''?>>Published</option>
            </select>
          </div>
          <div class="mb-0">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
              <option value="0">Uncategorized</option>
              <?php foreach($categories as $c): ?>
              <option value="<?=$c['id']?>" <?=$post['category_id']==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Featured Image</div>
        <div class="nm-admin-panel-body">
          <?php if($post['featured_image']): ?>
          <img src="<?=UPLOAD_URL.$post['featured_image']?>" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:var(--radius);margin-bottom:1rem">
          <?php endif; ?>
          <input type="file" class="form-control" name="featured_image" accept="image/*">
        </div>
      </div>

      <button type="submit" class="btn btn-nm-primary w-100 btn-lg">
        <i class="bi bi-check-circle me-2"></i>Update Post
      </button>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
