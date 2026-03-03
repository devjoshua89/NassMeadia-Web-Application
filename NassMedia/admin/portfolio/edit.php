<?php
$pageTitle  = 'Edit Project';
$activePage = 'portfolio';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM portfolio_projects WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();

if (!$project) { header('Location: index.php'); exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = sanitize($_POST['title'] ?? '');
    $slug     = generateSlug($title);
    $cat      = sanitize($_POST['category'] ?? 'documentary');
    $p_line   = sanitize($_POST['product_line'] ?? 'none');
    $client   = sanitize($_POST['client'] ?? '');
    $year     = intval($_POST['year'] ?? date('Y'));
    $desc     = $_POST['description'] ?? '';
    $video_url = sanitize($_POST['video_url'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $order    = intval($_POST['order_num'] ?? 0);

    if (!$title) {
        $error = 'Project title is required.';
    } else {
        // Handle thumbnail
        $thumbnail = $project['thumbnail'];
        if (!empty($_FILES['thumbnail']['name'])) {
            $up = handleFileUpload($_FILES['thumbnail'], 'portfolio');
            if ($up['success']) $thumbnail = $up['path'];
            else $error = $up['message'];
        } elseif (!empty($video_url) && (empty($thumbnail) || strpos($thumbnail, 'youtube.com') !== false || strpos($thumbnail, 'img.youtube.com') !== false)) {
            // Update YouTube thumbnail if it's a YT link and no custom thumb uploaded
            $ytThumb = getYoutubeThumbnail($video_url);
            if ($ytThumb) $thumbnail = $ytThumb;
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE portfolio_projects SET title=?, slug=?, category=?, product_line=?, client=?, year=?, description=?, video_url=?, featured=?, order_num=?, thumbnail=? WHERE id=?");
            $stmt->bind_param('sssssississi', $title, $slug, $cat, $p_line, $client, $year, $desc, $video_url, $featured, $order, $thumbnail, $id);
            
            if ($stmt->execute()) {
                logActivity('edit_project', "Project ID: $id");
                header('Location: ' . BASE_URL . '/admin/portfolio/index.php?msg=updated');
                exit;
            } else {
                $error = 'Database error: ' . $conn->error;
            }
        }
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <div class="d-flex align-items-center gap-3">
    <a href="<?=BASE_URL?>/admin/portfolio/index.php" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h1><?= $pageTitle ?></h1>
  </div>
</div>

<?php if($error): ?>
<div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle me-2"></i><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="nm-reveal">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="nm-admin-panel">
        <div class="nm-admin-panel-body">
          <div class="mb-4">
            <label class="form-label">Project Title *</label>
            <input type="text" class="form-control form-control-lg" name="title" required
                   placeholder="e.g. Echoes of the Sahel"
                   value="<?= htmlspecialchars($_POST['title'] ?? $project['title']) ?>">
          </div>
          <div class="mb-4">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="10" placeholder="Project details and storytelling..."><?= htmlspecialchars($_POST['description'] ?? $project['description']) ?></textarea>
          </div>
          <div class="mb-0">
            <label class="form-label">Primary Video / URL</label>
            <input type="text" class="form-control" name="video_url" 
                   placeholder="e.g. https://www.youtube.com/watch?v=..."
                   value="<?= htmlspecialchars($_POST['video_url'] ?? $project['video_url']) ?>">
            <p class="nm-help-text mt-2">If provided, this video will be featured at the top of the project page.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Settings</div>
        <div class="nm-admin-panel-body">
          <div class="mb-3">
            <label class="form-label">Category</label>
            <select class="form-select" name="category">
              <?php foreach(['documentary','photography','drone','films','events'] as $c): ?>
              <option value="<?= $c ?>" <?= ($_POST['category'] ?? $project['category']) === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Film Production Line</label>
            <select class="form-select" name="product_line">
              <option value="none" <?= ($_POST['product_line'] ?? $project['product_line']) === 'none' ? 'selected' : '' ?>>Standard Portfolio</option>
              <option value="happily_together" <?= ($_POST['product_line'] ?? $project['product_line']) === 'happily_together' ? 'selected' : '' ?>>Happily Together (Doc)</option>
              <option value="happily_together_studios" <?= ($_POST['product_line'] ?? $project['product_line']) === 'happily_together_studios' ? 'selected' : '' ?>>Happily Together Studios (Movie)</option>
            </select>
            <p class="nm-help-text mt-2">Choose if this project belongs to a specific film production line.</p>
          </div>
          <div class="mb-3">
            <label class="form-label">Client</label>
            <input type="text" class="form-control" name="client" placeholder="e.g. UN Environment"
                   value="<?= htmlspecialchars($_POST['client'] ?? $project['client']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Year</label>
            <input type="number" class="form-control" name="year" placeholder="2024"
                   value="<?= htmlspecialchars($_POST['year'] ?? $project['year']) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Order Index</label>
            <input type="number" class="form-control" name="order_num" value="<?= htmlspecialchars($_POST['order_num'] ?? $project['order_num']) ?>">
          </div>
          <div class="form-check form-switch mt-4">
            <input class="form-check-input" type="checkbox" name="featured" id="fSwitch" <?= ($_POST['featured'] ?? $project['featured']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="fSwitch">Featured Project</label>
          </div>
        </div>
      </div>

      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Thumbnail Image</div>
        <div class="nm-admin-panel-body">
          <?php if(!empty($project['thumbnail'])): ?>
          <img src="<?= UPLOAD_URL . $project['thumbnail'] ?>" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:var(--radius);margin-bottom:1rem">
          <?php endif; ?>
          <input type="file" class="form-control" name="thumbnail" accept="image/*">
          <p class="nm-help-text mt-2">Recommended size: 1200x675px (16:9)</p>
        </div>
      </div>

      <button type="submit" class="btn btn-nm-primary w-100 btn-lg">
        <i class="bi bi-check-circle me-2"></i>Update Project
      </button>
    </div>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
