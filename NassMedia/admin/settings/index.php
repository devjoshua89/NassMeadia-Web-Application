<?php
$pageTitle  = 'Site Settings';
$activePage = 'settings';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasRole(['super_admin'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = ?");
        $stmt->bind_param('sss', $key, $value, $value);
        $stmt->execute();
    }
    logActivity('update_settings', "Global settings updated");
    $success = 'Settings saved successfully!';
}

// Load current settings
$res = $conn->query("SELECT * FROM settings");
$settings = [];
while($row = $res->fetch_assoc()) $settings[$row['key']] = $row['value'];

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-gear me-2" style="color:var(--accent)"></i>Site Settings</h1>
</div>

<?php if($success): ?>
<div class="alert alert-success mb-4"><i class="bi bi-check-circle me-2"></i><?=$success?></div>
<?php endif; ?>

<form method="POST" class="nm-reveal">
  <div class="row g-4">
    <div class="col-lg-8">
      <!-- General Settings -->
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">General Information</div>
        <div class="nm-admin-panel-body">
          <div class="mb-4">
            <label class="form-label">Site Name</label>
            <input type="text" class="form-control" name="settings[site_name]" value="<?=htmlspecialchars($settings['site_name'] ?? 'Nass Media World')?>">
          </div>
          <div class="mb-4">
            <label class="form-label">Contact Email</label>
            <input type="email" class="form-control" name="settings[contact_email]" value="<?=htmlspecialchars($settings['contact_email'] ?? 'info@nassmedia.com')?>">
          </div>
          <div class="mb-0">
            <label class="form-label">Office Address</label>
            <textarea class="form-control" name="settings[office_address]" rows="2"><?=htmlspecialchars($settings['office_address'] ?? '')?></textarea>
          </div>
        </div>
      </div>

      <!-- Social Links -->
      <div class="nm-admin-panel">
        <div class="nm-admin-panel-header">Social Media & Links</div>
        <div class="nm-admin-panel-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">WhatsApp Number</label>
              <input type="text" class="form-control" name="settings[site_whatsapp]" value="<?=htmlspecialchars($settings['site_whatsapp'] ?? '')?>" placeholder="+234...">
            </div>
            <div class="col-md-6">
              <label class="form-label">Instagram URL</label>
              <input type="url" class="form-control" name="settings[social_instagram]" value="<?=htmlspecialchars($settings['social_instagram'] ?? '')?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">YouTube URL</label>
              <input type="url" class="form-control" name="settings[social_youtube]" value="<?=htmlspecialchars($settings['social_youtube'] ?? '')?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Facebook URL</label>
              <input type="url" class="form-control" name="settings[social_facebook]" value="<?=htmlspecialchars($settings['social_facebook'] ?? '')?>">
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="nm-admin-panel mb-4">
        <div class="nm-admin-panel-header">Publish Changes</div>
        <div class="nm-admin-panel-body">
          <p class="small text-muted mb-4">Updating these settings will affect the entire public website instantly.</p>
          <button type="submit" class="btn btn-nm-primary w-100 btn-lg">Save All Settings</button>
        </div>
      </div>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
