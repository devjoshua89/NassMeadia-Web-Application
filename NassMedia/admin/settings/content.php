<?php
$pageTitle  = 'Page Content';
$activePage = 'settings';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasRole(['super_admin'])) {
    foreach ($_POST['content'] as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = ?");
        $stmt->bind_param('sss', $key, $value, $value);
        $stmt->execute();
    }
    logActivity('update_content', "Site page content updated");
    $success = 'Page content updated successfully!';
}

// Load current settings
$res = $conn->query("SELECT * FROM settings");
$s = [];
while($row = $res->fetch_assoc()) $s[$row['key']] = $row['value'];

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-file-earmark-text me-2" style="color:var(--accent)"></i>Page Content</h1>
</div>

<?php if($success): ?>
<div class="alert alert-success mb-4"><i class="bi bi-check-circle me-2"></i><?=$success?></div>
<?php endif; ?>

<form method="POST" class="nm-reveal">
  <div class="row g-4">
    <div class="col-lg-8">
      <!-- About Section -->
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Company Story</div>
        <div class="nm-admin-panel-body">
          <div class="mb-4">
            <label class="form-label">About Story (Home/About Page)</label>
            <textarea class="form-control" name="content[about_story]" rows="6"><?=htmlspecialchars($s['about_story'] ?? '')?></textarea>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Mission Statement</label>
              <textarea class="form-control" name="content[site_mission]" rows="4"><?=htmlspecialchars($s['site_mission'] ?? '')?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Vision Statement</label>
              <textarea class="form-control" name="content[site_vision]" rows="4"><?=htmlspecialchars($s['site_vision'] ?? '')?></textarea>
            </div>
          </div>
        </div>
      </div>

      <!-- Founder Section -->
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Founder Profile</div>
        <div class="nm-admin-panel-body">
          <div class="mb-4">
            <label class="form-label">Founder Name</label>
            <input type="text" class="form-control" name="content[founder_name]" value="<?=htmlspecialchars($s['founder_name'] ?? 'Nasiru Saidu')?>">
          </div>
          <div class="mb-0">
            <label class="form-label">Founder Bio</label>
            <textarea class="form-control" name="content[founder_bio]" rows="6"><?=htmlspecialchars($s['founder_bio'] ?? '')?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Publishing</div>
        <div class="nm-admin-panel-body">
          <p class="small text-muted mb-4">These texts are used across various pages on the public website.</p>
          <button type="submit" class="btn btn-nm-primary w-100 btn-lg">Update Content</button>
        </div>
      </div>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
