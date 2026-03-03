<?php
$pageTitle  = 'Media Library';
$activePage = 'media';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Handle file upload
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media_file'])) {
    $up = handleFileUpload($_FILES['media_file'], 'library');
    if ($up['success']) {
        logActivity('upload_media', "Uploaded: " . basename($up['path']));
        $msg = 'File uploaded successfully!';
    } else {
        $msg = 'Error: ' . $up['message'];
    }
}

// Handle file deletion
if (isset($_GET['delete'])) {
    $fileToDelete = basename($_GET['delete']);
    $filePath = __DIR__ . '/../../uploads/library/' . $fileToDelete;
    
    if (file_exists($filePath)) {
        if (unlink($filePath)) {
            logActivity('delete_media', "Deleted: $fileToDelete");
            $msg = 'File deleted successfully!';
        } else {
            $msg = 'Error: Could not delete file.';
        }
    } else {
        $msg = 'Error: File not found.';
    }
}

// Get all files in uploads/library
$libraryDir = __DIR__ . '/../../uploads/library';
if (!is_dir($libraryDir)) mkdir($libraryDir, 0777, true);
$files = array_diff(scandir($libraryDir), ['.', '..']);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-folder2-open me-2" style="color:var(--accent)"></i>Media Library</h1>
  <form method="POST" enctype="multipart/form-data" class="d-flex gap-2">
    <input type="file" name="media_file" class="form-control form-control-sm" style="max-width:250px" required>
    <button type="submit" class="btn btn-nm-primary btn-sm">Upload</button>
  </form>
</div>

<?php if($msg): ?>
<div class="alert <?= strpos($msg, 'Error') === false ? 'alert-success' : 'alert-danger' ?> mb-4">
  <i class="bi bi-info-circle me-2"></i><?=$msg?>
</div>
<?php endif; ?>

<div class="nm-admin-panel">
  <div class="nm-admin-panel-body">
    <?php if(empty($files)): ?>
      <div class="text-center py-5 text-muted">
        <i class="bi bi-images" style="font-size:3rem;opacity:0.2;display:block;margin-bottom:1rem"></i>
        No files in the library yet.
      </div>
    <?php else: ?>
      <div class="nm-media-thumb-grid">
        <?php foreach($files as $file): 
          $path = 'library/' . $file;
          $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
          $isImg = in_array($ext, ['jpg','jpeg','png','gif','webp']);
        ?>
        <div class="nm-media-thumb-item">
          <?php if($isImg): ?>
            <img src="<?=UPLOAD_URL.$path?>" alt="<?=htmlspecialchars($file)?>">
          <?php else: ?>
            <div style="height:100%;display:grid;place-items:center;background:var(--bg-elevated);color:var(--text-muted)">
              <i class="bi bi-file-earmark" style="font-size:2rem"></i>
              <span style="font-size:0.6rem"><?=strtoupper($ext)?></span>
            </div>
          <?php endif; ?>
          <div class="nm-media-actions">
            <button class="btn btn-ghost btn-sm text-white" title="Copy Path" onclick="copyToClipboard('<?=UPLOAD_URL.$path?>')">
              <i class="bi bi-link-45deg"></i>
            </button>
            <a href="<?=UPLOAD_URL.$path?>" target="_blank" class="btn btn-ghost btn-sm text-white" title="View Full">
              <i class="bi bi-eye"></i>
            </a>
            <a href="?delete=<?=urlencode($file)?>" class="btn btn-ghost btn-sm text-danger" title="Delete" onclick="return confirm('Permanently delete this file?')">
              <i class="bi bi-trash"></i>
            </a>
          </div>
          <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,0.7);padding:4px 8px;font-size:0.65rem;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            <?=htmlspecialchars($file)?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(() => {
    showToast('Path copied to clipboard!');
  });
}
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
