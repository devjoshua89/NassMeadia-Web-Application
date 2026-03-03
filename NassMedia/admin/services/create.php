<?php
$pageTitle  = 'Add Service';
$activePage = 'services';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = sanitize($_POST['title'] ?? '');
    $slug       = generateSlug($title);
    $short_desc = sanitize($_POST['short_desc'] ?? '');
    $desc       = $_POST['description'] ?? '';
    $icon       = sanitize($_POST['icon'] ?? 'camera-video');
    $order      = intval($_POST['order_num'] ?? 0);
    $visible    = isset($_POST['visible']) ? 1 : 0;

    if (!$title) {
        $error = 'Service title is required.';
    } else {
        // Handle image
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $up = handleFileUpload($_FILES['image'], 'services');
            if ($up['success']) $image = $up['path'];
            else $error = $up['message'];
        }

        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO services (title, slug, short_desc, description, icon, order_num, visible, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('sssssiis', $title, $slug, $short_desc, $desc, $icon, $order, $visible, $image);
            
            if ($stmt->execute()) {
                logActivity('create_service', "Service: $title");
                header('Location: ' . BASE_URL . '/admin/services/index.php?msg=saved'); exit;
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
    <a href="<?=BASE_URL?>/admin/services/index.php" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h1>Add Service</h1>
  </div>
</div>

<?php if($error): ?>
<div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle me-2"></i><?=$error?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="nm-reveal">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="nm-admin-panel">
        <div class="nm-admin-panel-body">
          <div class="mb-4">
            <label class="form-label">Service Title *</label>
            <input type="text" class="form-control form-control-lg" name="title" required placeholder="e.g. Documentary Filmmaking" value="<?=htmlspecialchars($_POST['title']??'')?>">
          </div>
          <div class="mb-4">
            <label class="form-label">Short Description</label>
            <input type="text" class="form-control" name="short_desc" placeholder="One-line summary for cards" value="<?=htmlspecialchars($_POST['short_desc']??'')?>">
          </div>
          <div class="mb-0">
            <label class="form-label">Full Description</label>
            <textarea class="form-control" name="description" rows="10" placeholder="Detailed service information..."><?=htmlspecialchars($_POST['description']??'')?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Configuration</div>
        <div class="nm-admin-panel-body">
          <div class="mb-3">
            <label class="form-label">Bootstrap Icon Name</label>
            <div class="input-group">
              <span class="input-group-text bg-elevated border-border"><i class="bi bi-camera-video"></i></span>
              <input type="text" class="form-control" name="icon" placeholder="camera-video" value="<?=htmlspecialchars($_POST['icon']??'camera-video')?>">
            </div>
            <p class="nm-help-text mt-1">Use icons from <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a></p>
          </div>
          <div class="mb-3">
            <label class="form-label">Order Index</label>
            <input type="number" class="form-control" name="order_num" value="<?=htmlspecialchars($_POST['order_num']??0)?>">
          </div>
          <div class="form-check form-switch mt-4">
            <input class="form-check-input" type="checkbox" name="visible" id="vSwitch" checked>
            <label class="form-check-label" for="vSwitch">Visible on website</label>
          </div>
        </div>
      </div>

      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Service Image</div>
        <div class="nm-admin-panel-body">
          <input type="file" class="form-control" name="image" accept="image/*">
        </div>
      </div>

      <button type="submit" class="btn btn-nm-primary w-100 btn-lg">
        <i class="bi bi-check-circle me-2"></i>Save Service
      </button>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
