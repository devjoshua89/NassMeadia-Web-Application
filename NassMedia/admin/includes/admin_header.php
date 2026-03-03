<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$admin  = currentAdmin();
$counts = getAdminCounts();
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — NMW Admin' : 'Admin — Nass Media World' ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/theme.css">
  <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/admin.css">
  <?php if(isset($extraCss)) echo $extraCss; ?>
</head>
<body class="nm-admin-body">

<!-- ═══ SIDEBAR ════════════════════════════════════════════ -->
<aside class="nm-sidebar" id="nm-sidebar">
  <!-- Logo -->
  <div class="nm-sidebar-logo">
    <div style="width:36px;height:36px;background:var(--accent);border-radius:var(--radius);display:grid;place-items:center;font-size:1.1rem;font-weight:900;color:#fff;font-family:var(--font-display)">N</div>
    <div>
      <div class="nm-sidebar-logo-text">NASS<span>MEDIA</span></div>
      <div style="font-size:0.65rem;color:var(--text-muted);letter-spacing:1px">ADMIN PANEL</div>
    </div>
  </div>

  <!-- Main nav -->
  <div class="nm-sidebar-section">
    <div class="nm-sidebar-section-label">Main</div>
    <nav class="nm-sidebar-nav">
      <a href="<?=BASE_URL?>/admin/index.php" class="<?=$activePage==='dashboard'?'active':''?>">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
      </a>
    </nav>
  </div>

  <!-- Content -->
  <div class="nm-sidebar-section">
    <div class="nm-sidebar-section-label">Media Management</div>
    <nav class="nm-sidebar-nav">
      <a href="<?=BASE_URL?>/admin/portfolio/index.php" class="<?= (strpos($_SERVER['PHP_SELF'], 'portfolio') !== false) ? 'active' : '' ?>">
        <i class="bi bi-images"></i> Portfolio
      </a>
      <a href="<?=BASE_URL?>/admin/services/index.php" class="<?=$activePage==='services'?'active':''?>">
        <i class="bi bi-camera-video"></i> Services
      </a>
      <a href="<?=BASE_URL?>/admin/blog/index.php" class="<?=$activePage==='blog'?'active':''?>">
        <i class="bi bi-file-text"></i> Blog / News
      </a>
      <a href="<?=BASE_URL?>/admin/media/index.php" class="<?=$activePage==='media'?'active':''?>">
        <i class="bi bi-folder2-open"></i> Media Library
      </a>
    </nav>
  </div>

  <!-- Inbox -->
  <div class="nm-sidebar-section">
    <div class="nm-sidebar-section-label">Inbox</div>
    <nav class="nm-sidebar-nav">
      <a href="<?=BASE_URL?>/admin/requests/index.php" class="<?=$activePage==='requests'?'active':''?>">
        <i class="bi bi-calendar-check"></i> Service Requests
        <?php if($counts['requests']>0): ?><span class="nm-nav-badge"><?=$counts['requests']?></span><?php endif; ?>
      </a>
      <a href="<?=BASE_URL?>/admin/training/index.php" class="<?=$activePage==='training'?'active':''?>">
        <i class="bi bi-mortarboard"></i> Training
        <?php if($counts['trainings']>0): ?><span class="nm-nav-badge"><?=$counts['trainings']?></span><?php endif; ?>
      </a>
      <a href="<?=BASE_URL?>/admin/settings/messages.php" class="<?=$activePage==='messages'?'active':''?>">
        <i class="bi bi-chat-left-text"></i> Messages
        <?php if($counts['messages']>0): ?><span class="nm-nav-badge"><?=$counts['messages']?></span><?php endif; ?>
      </a>
    </nav>
  </div>

  <!-- System -->
  <div class="nm-sidebar-section">
    <div class="nm-sidebar-section-label">System</div>
    <nav class="nm-sidebar-nav">
      <a href="<?=BASE_URL?>/admin/settings/index.php" class="<?=$activePage==='settings'?'active':''?>">
        <i class="bi bi-gear"></i> Site Settings
      </a>
      <a href="<?=BASE_URL?>/admin/settings/content.php" class="<?=$activePage==='content'?'active':''?>">
        <i class="bi bi-file-earmark-text"></i> Page Content
      </a>
      <a href="<?=BASE_URL?>/admin/settings/logs.php" class="<?=$activePage==='logs'?'active':''?>">
        <i class="bi bi-list-ul"></i> Activity Logs
      </a>
    </nav>
  </div>

  <!-- Footer -->
  <div class="nm-sidebar-footer">
    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.75rem">
      <div style="width:34px;height:34px;background:var(--accent);border-radius:50%;display:grid;place-items:center;color:#fff;font-weight:700;font-size:0.875rem;flex-shrink:0">
        <?= strtoupper(substr($admin['name'],0,1)) ?>
      </div>
      <div style="overflow:hidden">
        <div style="font-size:0.85rem;font-weight:600;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars($admin['name'])?></div>
        <div style="font-size:0.7rem;color:var(--text-muted)"><?=ucfirst(str_replace('_',' ',$admin['role']))?></div>
      </div>
    </div>
    <a href="<?=BASE_URL?>/admin/logout.php" class="btn btn-ghost btn-sm w-100" style="font-size:0.8rem">
      <i class="bi bi-box-arrow-right me-2"></i>Logout
    </a>
  </div>
</aside>

<!-- ═══ MAIN WRAPPER ════════════════════════════════════════ -->
<div class="nm-admin-main">

  <!-- TOPBAR -->
  <header class="nm-topbar">
    <div style="display:flex;align-items:center;gap:0.75rem">
      <!-- Mobile sidebar toggle -->
      <button id="nm-sidebar-toggle" type="button" style="background:none;border:none;color:var(--text-primary);font-size:1.2rem;padding:0;display:none" class="d-lg-none">
        <i class="bi bi-list"></i>
      </button>
      <span class="nm-topbar-title">
        <?= htmlspecialchars($pageTitle ?? 'Dashboard') ?>
      </span>
    </div>
    <div class="nm-topbar-right">
      <button id="nm-theme-toggle" class="btn btn-ghost btn-sm" style="width:36px;height:36px;padding:0;display:grid;place-items:center;border-radius:50%">
        <i class="bi bi-sun-fill"></i>
      </button>
      <a href="<?=BASE_URL?>" target="_blank" class="btn btn-ghost btn-sm">
        <i class="bi bi-box-arrow-up-right me-1"></i>View Site
      </a>
      <div class="dropdown">
        <div class="nm-topbar-avatar dropdown-toggle" role="button" data-bs-toggle="dropdown">
          <?= strtoupper(substr($admin['name'],0,1)) ?>
        </div>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?=BASE_URL?>/admin/settings/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
          <li><hr class="dropdown-divider" style="border-color:var(--border)"></li>
          <li><a class="dropdown-item" href="<?=BASE_URL?>/admin/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </header>

  <!-- CONTENT -->
  <main class="nm-admin-content">
