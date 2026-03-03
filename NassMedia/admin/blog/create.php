<?php
$pageTitle  = 'New Blog Post';
$activePage = 'blog';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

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
    $authorId = $admin['id'];
    $pubAt    = ($status === 'published') ? date('Y-m-d H:i:s') : null;

    if (!$title || !$content) {
        $error = 'Title and content are required.';
    } else {
        // Handle image
        $image = null;
        if (!empty($_FILES['featured_image']['name'])) {
            $up = handleFileUpload($_FILES['featured_image'], 'blog');
            if ($up['success']) $image = $up['path'];
            else $error = $up['message'];
        }

        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO blog_posts (title, slug, content, excerpt, featured_image, status, author_id, category_id, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssssiis', $title, $slug, $content, $excerpt, $image, $status, $authorId, $catId, $pubAt);
            
            if ($stmt->execute()) {
                $pid = $conn->insert_id;
                logActivity('create_post', "Post ID: $pid - $title");
                header('Location: index.php?msg=saved'); exit;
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
    <h1>New Blog Post</h1>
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
            <input type="text" class="form-control form-control-lg" name="title" required placeholder="Enter post title..." value="<?=htmlspecialchars($_POST['title']??'')?>">
          </div>
          <div class="mb-4">
            <label class="form-label">Excerpt (Optional)</label>
            <textarea class="form-control" name="excerpt" rows="2" placeholder="Brief summary for list view..."><?=htmlspecialchars($_POST['excerpt']??'')?></textarea>
          </div>
          <div class="mb-0">
            <label class="form-label">Content *</label>
            <textarea class="form-control" name="content" id="blog-editor" rows="20" placeholder="Write your story here..."><?=htmlspecialchars($_POST['content']??'')?></textarea>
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
              <option value="draft">Draft</option>
              <option value="published">Published</option>
            </select>
          </div>
          <div class="mb-0">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
              <option value="0">Uncategorized</option>
              <?php foreach($categories as $c): ?>
              <option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Featured Image</div>
        <div class="nm-admin-panel-body">
          <input type="file" class="form-control" name="featured_image" accept="image/*">
        </div>
      </div>

      <button type="submit" class="btn btn-nm-primary w-100 btn-lg">
        <i class="bi bi-send me-2"></i>Save Post
      </button>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
