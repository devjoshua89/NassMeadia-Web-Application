<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
$redirect = $_GET['redirect'] ?? (BASE_URL . '/admin/index.php');

// Already logged in
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . '/admin/index.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Set session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin']    = $admin;

            // Update last login
            $stmt_up = $conn->prepare("UPDATE admins SET last_login=NOW() WHERE id=?");
            $stmt_up->bind_param('i', $admin['id']);
            $stmt_up->execute();

            // Log activity
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            $action = 'login';
            $details = 'Admin logged in';
            $stmt_log = $conn->prepare("INSERT INTO activity_logs (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
            $stmt_log->bind_param('isss', $admin['id'], $action, $details, $ip);
            $stmt_log->execute();

            // Success redirect
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Nass Media World</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/theme.css">
  <style>
    body { min-height: 100vh; background: var(--bg-primary); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
    body::before { content:''; position:absolute; top:-20%; right:-10%; width:500px; height:500px; background: radial-gradient(circle, rgba(229,9,20,0.06) 0%, transparent 70%); }
    body::after { content:''; position:absolute; bottom:-20%; left:-10%; width:400px; height:400px; background: radial-gradient(circle, rgba(229,9,20,0.04) 0%, transparent 70%); }
    .nm-login-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 3rem 2.5rem; width: 100%; max-width: 420px; position: relative; z-index: 1; box-shadow: var(--shadow-lg); }
    .nm-login-brand { font-family: var(--font-display); font-size: 1.5rem; font-weight: 800; color: var(--text-primary); margin-bottom: 0.25rem; }
    .nm-login-brand span { color: var(--accent); }
  </style>
</head>
<body>

<div class="nm-login-card">
  <div class="text-center mb-4">
    <div class="nm-login-brand">NASS<span>MEDIA</span></div>
    <p style="font-size:0.8rem;color:var(--text-muted);letter-spacing:2px;text-transform:uppercase">Admin Panel</p>
  </div>

  <h4 style="font-size:1.15rem;font-weight:700;margin-bottom:0.4rem">Sign In</h4>
  <p style="color:var(--text-muted);font-size:0.875rem;margin-bottom:1.75rem">Enter your credentials to access the dashboard.</p>

  <?php if($error): ?>
  <div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle me-2"></i><?=htmlspecialchars($error)?></div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <div class="mb-3">
      <label class="form-label">Email Address</label>
      <input type="email" class="form-control" name="email" required autofocus
             placeholder="admin@nassmedia.com"
             value="<?=htmlspecialchars($_POST['email']??'')?>">
    </div>
    <div class="mb-4">
      <label class="form-label">Password</label>
      <div style="position:relative">
        <input type="password" class="form-control" name="password" id="admin-password" required placeholder="••••••••">
        <button type="button" onclick="togglePassword()"
                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer" tabindex="-1">
          <i class="bi bi-eye" id="pw-eye"></i>
        </button>
      </div>
    </div>
    <button type="submit" class="btn btn-nm-primary w-100 btn-lg">
      <i class="bi bi-arrow-right-circle me-2"></i>Sign In
    </button>
  </form>

  <div style="text-align:center;margin-top:1.5rem">
    <a href="<?=BASE_URL?>" style="font-size:0.8rem;color:var(--text-muted)">
      <i class="bi bi-arrow-left me-1"></i>Back to website
    </a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
  const input = document.getElementById('admin-password');
  const icon  = document.getElementById('pw-eye');
  input.type  = input.type === 'password' ? 'text' : 'password';
  icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
</body>
</html>
