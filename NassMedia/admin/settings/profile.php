<?php
$pageTitle  = 'My Profile';
$activePage = 'settings';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$admin = currentAdmin();
$adminId = $_SESSION['admin_id'];

$success = '';
$error = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name  = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);

    if (empty($name) || empty($email)) {
        $error = 'Name and Email are required.';
    } else {
        $stmt = $conn->prepare("UPDATE admins SET name = ?, email = ? WHERE id = ?");
        $stmt->bind_param('ssi', $name, $email, $adminId);
        if ($stmt->execute()) {
            // Update session data
            $_SESSION['admin']['name'] = $name;
            $_SESSION['admin']['email'] = $email;
            $admin = $_SESSION['admin'];
            logActivity('update_profile', "Updated personal profile");
            $success = 'Profile updated successfully!';
        } else {
            $error = 'Error updating profile: ' . $conn->error;
        }
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPass = $_POST['current_password'];
    $newPass     = $_POST['new_password'];
    $confirmPass = $_POST['confirm_password'];

    // Verify current password
    $stmt = $conn->prepare("SELECT password_hash FROM admins WHERE id = ?");
    $stmt->bind_param('i', $adminId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    if (!password_verify($currentPass, $row['password_hash'])) {
        $error = 'Current password is incorrect.';
    } elseif ($newPass !== $confirmPass) {
        $error = 'New passwords do not match.';
    } elseif (strlen($newPass) < 8) {
        $error = 'New password must be at least 8 characters.';
    } else {
        $newHash = password_hash($newPass, PASSWORD_DEFAULT);
        $upStmt = $conn->prepare("UPDATE admins SET password_hash = ? WHERE id = ?");
        $upStmt->bind_param('si', $newHash, $adminId);
        if ($upStmt->execute()) {
            logActivity('change_password', "Changed personal password");
            $success = 'Password changed successfully!';
        } else {
            $error = 'Error changing password.';
        }
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-person-circle me-2" style="color:var(--accent)"></i>My Profile</h1>
</div>

<?php if($success): ?>
<div class="alert alert-success mb-4"><i class="bi bi-check-circle me-2"></i><?=$success?></div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle me-2"></i><?=$error?></div>
<?php endif; ?>

<div class="row g-4">
  <!-- Profile Info -->
  <div class="col-lg-6">
    <div class="nm-admin-panel h-100">
      <div class="nm-admin-panel-header">Personal Information</div>
      <div class="nm-admin-panel-body">
        <form method="POST">
          <div class="mb-4">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="name" value="<?=htmlspecialchars($admin['name'])?>" required>
          </div>
          <div class="mb-4">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" name="email" value="<?=htmlspecialchars($admin['email'])?>" required>
          </div>
          <div class="mb-4">
            <label class="form-label">Role</label>
            <input type="text" class="form-control" value="<?=ucfirst(str_replace('_',' ',$admin['role']))?>" readonly style="background:var(--bg-secondary);opacity:0.7">
            <div class="form-text text-muted">Role cannot be changed by the user.</div>
          </div>
          <button type="submit" name="update_profile" class="btn btn-nm-primary w-100">Update Profile</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Password Change -->
  <div class="col-lg-6">
    <div class="nm-admin-panel h-100">
      <div class="nm-admin-panel-header">Security / Change Password</div>
      <div class="nm-admin-panel-body">
        <form method="POST">
          <div class="mb-4">
            <label class="form-label">Current Password</label>
            <input type="password" class="form-control" name="current_password" required>
          </div>
          <div class="mb-4">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control" name="new_password" required minlength="8">
          </div>
          <div class="mb-4">
            <label class="form-label">Confirm New Password</label>
            <input type="password" class="form-control" name="confirm_password" required minlength="8">
          </div>
          <button type="submit" name="change_password" class="btn btn-ghost w-100">Change Password</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>