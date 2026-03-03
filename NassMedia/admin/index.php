<?php
$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$admin  = currentAdmin();
$counts = getAdminCounts();

// Recent requests
$recentReqs = $conn->query("SELECT * FROM service_requests ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
// Recent messages
$recentMsgs = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
// Activity logs
$logs = $conn->query("SELECT al.*, a.name as admin_name FROM activity_logs al LEFT JOIN admins a ON al.admin_id=a.id ORDER BY al.created_at DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);
// Monthly stats
$thisMonth  = $conn->query("SELECT COUNT(*) FROM service_requests WHERE MONTH(created_at)=MONTH(NOW())")->fetch_row()[0];
$totalViews = $conn->query("SELECT SUM(views) FROM blog_posts")->fetch_row()[0] ?? 0;
?>

<?php require_once __DIR__ . '/includes/admin_header.php'; ?>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="nm-kpi-card">
      <div class="nm-kpi-icon red"><i class="bi bi-calendar-check-fill"></i></div>
      <div class="nm-kpi-body">
        <div class="nm-kpi-label">Pending Requests</div>
        <div class="nm-kpi-value"><?=$counts['requests']?></div>
        <div class="nm-kpi-sub"><?=$thisMonth?> this month</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="nm-kpi-card">
      <div class="nm-kpi-icon blue"><i class="bi bi-images"></i></div>
      <div class="nm-kpi-body">
        <div class="nm-kpi-label">Projects</div>
        <div class="nm-kpi-value"><?=$counts['projects']?></div>
        <div class="nm-kpi-sub">In portfolio</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="nm-kpi-card">
      <div class="nm-kpi-icon green"><i class="bi bi-file-text-fill"></i></div>
      <div class="nm-kpi-body">
        <div class="nm-kpi-label">Published Posts</div>
        <div class="nm-kpi-value"><?=$counts['posts']?></div>
        <div class="nm-kpi-sub"><?=number_format($totalViews)?> total views</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="nm-kpi-card">
      <div class="nm-kpi-icon gold"><i class="bi bi-mortarboard-fill"></i></div>
      <div class="nm-kpi-body">
        <div class="nm-kpi-label">Training Registrations</div>
        <div class="nm-kpi-value"><?=$counts['trainings']?></div>
        <div class="nm-kpi-sub">Pending confirmation</div>
      </div>
    </div>
  </div>
</div>

<!-- Two column layout: requests + logs -->
<div class="row g-4 mb-4">
  <!-- Recent Requests -->
  <div class="col-lg-7">
    <div class="nm-admin-panel">
      <div class="nm-admin-panel-header">
        <span class="nm-admin-panel-title">Recent Service Requests</span>
        <a href="<?=BASE_URL?>/admin/requests/index.php" class="btn btn-ghost btn-sm">View All</a>
      </div>
      <div style="overflow-x:auto">
        <table class="table table-sm mb-0">
          <thead>
            <tr>
              <th>Name</th><th>Service</th><th>Date</th><th>Status</th><th></th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($recentReqs)): ?>
            <tr><td colspan="5" class="text-center py-4" style="color:var(--text-muted)">No requests yet</td></tr>
            <?php else: foreach($recentReqs as $r): ?>
            <tr>
              <td data-label="Name" style="font-weight:500"><?=htmlspecialchars($r['name'])?></td>
              <td data-label="Service" style="color:var(--text-secondary);font-size:0.85rem"><?=htmlspecialchars($r['service_type'])?></td>
              <td data-label="Date" style="color:var(--text-muted);font-size:0.8rem"><?=date('M j',strtotime($r['created_at']))?></td>
              <td data-label="Status"><span class="nm-status nm-status-<?=$r['status']?>"><?=str_replace('_',' ',ucfirst($r['status']))?></span></td>
              <td data-label="View"><a href="<?=BASE_URL?>/admin/requests/view.php?id=<?=$r['id']?>" class="btn btn-ghost btn-sm" style="padding:0.2rem 0.5rem">→</a></td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Activity Log -->
  <div class="col-lg-5">
    <div class="nm-admin-panel h-100">
      <div class="nm-admin-panel-header">
        <span class="nm-admin-panel-title">Recent Activity</span>
        <a href="<?=BASE_URL?>/admin/settings/logs.php" class="btn btn-ghost btn-sm">All Logs</a>
      </div>
      <div class="nm-admin-panel-body">
        <?php if(empty($logs)): ?>
        <p style="color:var(--text-muted);font-size:0.875rem">No activity logged yet.</p>
        <?php else: foreach($logs as $log): ?>
        <div class="nm-activity-item">
          <div class="nm-activity-dot" style="background:<?=$log['action']==='login'?'#22c55e':'var(--accent)'?>"></div>
          <div class="flex-1">
            <div class="nm-activity-text">
              <strong style="color:var(--text-primary)"><?=htmlspecialchars($log['admin_name']??'System')?></strong>
              &nbsp;<?=htmlspecialchars($log['action'])?>
              <?php if($log['details']): ?><span style="color:var(--text-muted)"> — <?=htmlspecialchars($log['details'])?></span><?php endif; ?>
            </div>
            <div class="nm-activity-time"><?=timeAgo($log['created_at'])?></div>
          </div>
        </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Quick links -->
<div class="nm-admin-panel">
  <div class="nm-admin-panel-header">
    <span class="nm-admin-panel-title">Quick Actions</span>
  </div>
  <div class="nm-admin-panel-body">
    <div class="d-flex flex-wrap gap-2">
      <a href="<?=BASE_URL?>/admin/portfolio/create.php" class="btn btn-nm-primary btn-sm"><i class="bi bi-plus me-1"></i>New Project</a>
      <a href="<?=BASE_URL?>/admin/blog/create.php" class="btn btn-nm-primary btn-sm"><i class="bi bi-plus me-1"></i>New Post</a>
      <a href="<?=BASE_URL?>/admin/requests/index.php" class="btn btn-ghost btn-sm"><i class="bi bi-calendar-check me-1"></i>View Requests</a>
      <a href="<?=BASE_URL?>/admin/training/index.php" class="btn btn-ghost btn-sm"><i class="bi bi-mortarboard me-1"></i>Training Registrations</a>
      <a href="<?=BASE_URL?>/admin/settings/index.php" class="btn btn-ghost btn-sm"><i class="bi bi-gear me-1"></i>Settings</a>
      <a href="<?=BASE_URL?>/admin/media/index.php" class="btn btn-ghost btn-sm"><i class="bi bi-folder2-open me-1"></i>Media Library</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
