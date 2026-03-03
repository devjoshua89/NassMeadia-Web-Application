<?php
$pageTitle  = 'Manage Project Media';
$activePage = 'portfolio';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$projectId = intval($_GET['project_id'] ?? 0);
if (!$projectId) { header('Location: index.php'); exit; }

// Get project info
$stmt = $conn->prepare("SELECT title FROM portfolio_projects WHERE id = ?");
$stmt->bind_param('i', $projectId);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();
if (!$project) { header('Location: index.php'); exit; }

$msg = '';

// Handle add media
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_media'])) {
    $type    = sanitize($_POST['media_type']);
    $caption = sanitize($_POST['caption'] ?? '');
    $filePath = '';
    $thumbPath = sanitize($_POST['thumb_url'] ?? '');

    if ($type === 'video') {
        $filePath = sanitize($_POST['video_url'] ?? '');
    } else {
        if (!empty($_FILES['image_file']['name'])) {
            $up = handleFileUpload($_FILES['image_file'], 'portfolio');
            if ($up['success']) $filePath = $up['path'];
            else $msg = 'Error: ' . $up['message'];
        }
    }

    if (!$msg && $filePath) {
        $stmt = $conn->prepare("INSERT INTO portfolio_media (project_id, media_type, file_path, thumbnail_path, caption) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('issss', $projectId, $type, $filePath, $thumbPath, $caption);
        if ($stmt->execute()) {
            logActivity('add_project_media', "Project: {$project['title']}");
            $msg = 'Media added successfully!';
        }
    }
}

// Handle delete media
if (isset($_GET['delete'])) {
    $delId = intval($_GET['delete']);
    $conn->query("DELETE FROM portfolio_media WHERE id=$delId AND project_id=$projectId");
    header("Location: media.php?project_id=$projectId&msg=deleted"); exit;
}

$media = $conn->query("SELECT * FROM portfolio_media WHERE project_id=$projectId ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <div class="d-flex align-items-center gap-3">
    <a href="index.php" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h1>Manage Media: <?=htmlspecialchars($project['title'])?></h1>
  </div>
</div>

<?php if($msg || isset($_GET['msg'])): ?>
<div class="alert alert-success mb-4">
  <i class="bi bi-check-circle me-2"></i>
  <?= $msg ?: ($_GET['msg']==='deleted'?'Media deleted.':'Done!') ?>
</div>
<?php endif; ?>

<div class="row g-4">
  <!-- Add Media Form -->
  <div class="col-lg-4">
    <div class="nm-admin-panel">
      <div class="nm-admin-panel-header">Add New Media</div>
      <div class="nm-admin-panel-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Media Type</label>
            <select name="media_type" id="media-type-select" class="form-select">
              <option value="image">Image</option>
              <option value="video">Video (URL)</option>
            </select>
          </div>

          <div id="video-fields" class="d-none">
            <div class="mb-3">
              <label class="form-label">Video URL (YouTube/Direct)</label>
              <input type="text" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
            </div>
            <div class="mb-3">
              <label class="form-label">Video Thumbnail URL (Optional)</label>
              <input type="text" name="thumb_url" class="form-control" placeholder="https://img.youtube.com/vi/...">
            </div>
          </div>

          <div id="image-fields">
            <div class="mb-3">
              <label class="form-label">Upload Image</label>
              <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label">Caption / Title</label>
            <input type="text" name="caption" class="form-control" placeholder="Short description...">
          </div>

          <button type="submit" name="add_media" class="btn btn-nm-primary w-100">Add to Project</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Media List -->
  <div class="col-lg-8">
    <div class="nm-admin-panel">
      <div class="nm-admin-panel-header">Current Media</div>
      <div class="nm-admin-panel-body">
        <?php if(empty($media)): ?>
          <p class="text-muted text-center py-4">No media items added to this project yet.</p>
        <?php else: ?>
          <div class="row g-3">
            <?php foreach($media as $m): 
              $isImg = $m['media_type']==='image';
              $thumb = $m['thumbnail_path'] ?: ($isImg ? $m['file_path'] : '');
              $thumbUrl = (strpos($thumb, 'http')===0) ? $thumb : UPLOAD_URL.$thumb;
            ?>
            <div class="col-md-4">
              <div class="nm-media-thumb-item">
                <?php if($thumb): ?>
                  <img src="<?=$thumbUrl?>" alt="Media">
                <?php else: ?>
                  <div style="height:100%;display:grid;place-items:center;background:var(--bg-elevated)">
                    <i class="bi bi-play-btn" style="font-size:2rem;color:var(--accent)"></i>
                  </div>
                <?php endif; ?>
                <div class="nm-media-actions">
                  <a href="?project_id=<?=$projectId?>&delete=<?=$m['id']?>" class="btn btn-ghost btn-sm text-danger" onclick="return confirm('Remove this media?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
                <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,0.7);padding:4px 8px;font-size:0.65rem;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                  <?=ucfirst($m['media_type'])?>: <?=htmlspecialchars($m['caption'] ?: 'No caption')?>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('media-type-select').addEventListener('change', function() {
  const isVideo = this.value === 'video';
  document.getElementById('video-fields').classList.toggle('d-none', !isVideo);
  document.getElementById('image-fields').classList.toggle('d-none', isVideo);
});
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
