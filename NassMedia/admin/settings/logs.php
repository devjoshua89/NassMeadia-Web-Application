<?php
$pageTitle  = 'Activity Logs';
$activePage = 'logs';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$logs = $conn->query("SELECT al.*, a.name as admin_name FROM activity_logs al LEFT JOIN admins a ON al.admin_id=a.id ORDER BY al.created_at DESC LIMIT 100")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-list-ul me-2" style="color:var(--accent)"></i>Activity Logs</h1>
</div>

<div class="nm-admin-panel">
  <div class="nm-admin-panel-header">Recent System Actions</div>
  <div style="overflow-x:auto">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Admin</th>
          <th>Action</th>
          <th>Details</th>
          <th>IP Address</th>
          <th>Date & Time</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($logs)): ?>
        <tr><td colspan="5" class="text-center py-5" style="color:var(--text-muted)">No activity logs found.</td></tr>
        <?php else: foreach($logs as $l): ?>
        <tr>
          <td data-label="Admin" style="font-weight:600;color:var(--text-primary)"><?=htmlspecialchars($l['admin_name'] ?? 'System')?></td>
          <td data-label="Action"><span class="nm-chip nm-chip-accent"><?=str_replace('_',' ',ucfirst($l['action']))?></span></td>
          <td data-label="Details" style="font-size:0.85rem;color:var(--text-secondary)"><?=htmlspecialchars($l['details'])?></td>
          <td data-label="IP" style="font-family:monospace;font-size:0.75rem;color:var(--text-muted)"><?=$l['ip_address']?></td>
          <td data-label="Date" style="font-size:0.8rem;color:var(--text-muted)"><?=date('M j, Y — H:i', strtotime($l['created_at']))?></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
