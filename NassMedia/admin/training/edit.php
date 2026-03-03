<?php
$pageTitle  = 'Edit Training Program';
$activePage = 'training';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM trainings WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$training = $stmt->get_result()->fetch_assoc();

if (!$training) { header('Location: index.php'); exit; }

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
        $image = $training['image'];
        if (!empty($_FILES['image']['name'])) {
            $up = handleFileUpload($_FILES['image'], 'training');
            if ($up['success']) $image = $up['path'];
            else $error = $up['message'];
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE trainings SET title=?, slug=?, description=?, duration=?, fee=?, image=?, visible=? WHERE id=?");
            $stmt->bind_param('ssssssii', $title, $slug, $desc, $duration, $fee, $image, $visible, $id);
            
            if ($stmt->execute()) {
                logActivity('edit_training', "Program ID: $id - $title");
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
    <h1>Edit Program</h1>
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
            <input type="text" class="form-control form-control-lg" name="title" required value="<?=htmlspecialchars($training['title'])?>">
          </div>
          <div class="mb-0">
            <label class="form-label">Full Description</label>
            <textarea class="form-control" name="description" rows="12"><?=htmlspecialchars($training['description'])?></textarea>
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
            <input type="text" class="form-control" name="duration" value="<?=htmlspecialchars($training['duration']??'')?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Fee</label>
            <input type="text" class="form-control" name="fee" value="<?=htmlspecialchars($training['fee']??'')?>">
          </div>
          <div class="form-check form-switch mt-4">
            <input class="form-check-input" type="checkbox" name="visible" id="vSwitch" <?=$training['visible']?'checked':''?>>
            <label class="form-check-label" for="vSwitch">Active (Visible)</label>
          </div>
        </div>
      </div>

      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Cover Image</div>
        <div class="nm-admin-panel-body">
          <?php if($training['image']): ?>
          <img src="<?=UPLOAD_URL.$training['image']?>" style="width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:var(--radius);margin-bottom:1rem">
          <?php endif; ?>
          <input type="file" class="form-control" name="image" accept="image/*">
        </div>
      </div>

      <button type="submit" class="btn btn-nm-primary w-100 btn-lg">
        <i class="bi bi-check-circle me-2"></i>Update Program
      </button>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
