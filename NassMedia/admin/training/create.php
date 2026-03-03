<?php
$pageTitle  = 'New Training Program';
$activePage = 'training';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = sanitize($_POST['title'] ?? '');
    $slug     = generateSlug($title);
    $duration = sanitize($_POST['duration'] ?? '');
    $fee      = sanitize($_POST['fee'] ?? '');
    $desc     = $_POST['description'] ?? '';
    $visible  = isset($_POST['visible']) ? 1 : 0;

    if (!$title) {
        $error = 'Title is required.';
    } else {
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $up = handleFileUpload($_FILES['image'], 'training');
            if ($up['success']) $image = $up['path'];
            else $error = $up['message'];
        }

        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO trainings (title, slug, description, duration, fee, image, visible) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssssi', $title, $slug, $desc, $duration, $fee, $image, $visible);
            
            if ($stmt->execute()) {
                logActivity('create_training', "Program: $title");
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
    <h1>New Program</h1>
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
            <label class="form-label">Program Title *</label>
            <input type="text" class="form-control form-control-lg" name="title" required placeholder="e.g. Advanced Cinematography" value="<?=htmlspecialchars($_POST['title']??'')?>">
          </div>
          <div class="mb-0">
            <label class="form-label">Full Description</label>
            <textarea class="form-control" name="description" rows="12" placeholder="Syllabus, requirements, and outcomes..."><?=htmlspecialchars($_POST['description']??'')?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Program Details</div>
        <div class="nm-admin-panel-body">
          <div class="mb-3">
            <label class="form-label">Duration</label>
            <input type="text" class="form-control" name="duration" placeholder="e.g. 4 Weeks" value="<?=htmlspecialchars($_POST['duration']??'')?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Fee</label>
            <input type="text" class="form-control" name="fee" placeholder="e.g. ₦50,000" value="<?=htmlspecialchars($_POST['fee']??'')?>">
          </div>
          <div class="form-check form-switch mt-4">
            <input class="form-check-input" type="checkbox" name="visible" id="vSwitch" checked>
            <label class="form-check-label" for="vSwitch">Active (Visible)</label>
          </div>
        </div>
      </div>

      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Cover Image</div>
        <div class="nm-admin-panel-body">
          <input type="file" class="form-control" name="image" accept="image/*">
        </div>
      </div>

      <button type="submit" class="btn btn-nm-primary w-100 btn-lg">
        <i class="bi bi-mortarboard me-2"></i>Save Program
      </button>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
