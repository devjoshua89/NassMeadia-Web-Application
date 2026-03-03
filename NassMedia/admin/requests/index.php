<?php
$pageTitle  = 'Service Requests';
$activePage = 'requests';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Filters
$status = sanitize($_GET['status'] ?? 'all');
$search = sanitize($_GET['q'] ?? '');

$where = '1=1';
if ($status !== 'all') $where .= " AND status='$status'";
if ($search) $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR service_type LIKE '%$search%')";

$requests = $conn->query("SELECT * FROM service_requests WHERE $where ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-calendar-check me-2" style="color:var(--accent)"></i>Service Requests</h1>
</div>

<div class="nm-admin-panel mb-4">
  <div class="nm-admin-panel-body" style="padding:1rem 1.25rem">
    <form method="GET" class="d-flex gap-2 flex-wrap align-items-end nm-auto-search">
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Search</label>
        <input type="text" class="form-control form-control-sm" name="q" placeholder="Name, email, service..." value="<?=htmlspecialchars($search)?>" autofocus onfocus="var val=this.value; this.value=''; this.value=val;">
      </div>
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Status</label>
        <select class="form-select form-select-sm" name="status">
          <option value="all" <?=$status==='all'?'selected':''?>>All Status</option>
          <option value="pending" <?=$status==='pending'?'selected':''?>>Pending</option>
          <option value="in_progress" <?=$status==='in_progress'?'selected':''?>>In Progress</option>
          <option value="completed" <?=$status==='completed'?'selected':''?>>Completed</option>
          <option value="cancelled" <?=$status==='cancelled'?'selected':''?>>Cancelled</option>
        </select>
      </div>
      <?php if($search||$status!=='all'): ?><a href="<?=BASE_URL?>/admin/requests/index.php" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
    </form>
  </div>
</div>

<div class="nm-admin-panel">
  <div style="overflow-x:auto">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Client</th>
          <th>Service</th>
          <th>Date Requested</th>
          <th>Event Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($requests)): ?>
        <tr><td colspan="6" class="text-center py-5" style="color:var(--text-muted)">No requests found.</td></tr>
        <?php else: foreach($requests as $r): ?>
        <tr>
          <td data-label="Client">
            <div style="font-weight:600;color:var(--text-primary)"><?=htmlspecialchars($r['name'])?></div>
            <div style="font-size:0.75rem;color:var(--text-muted)"><?=htmlspecialchars($r['email'])?></div>
          </td>
          <td data-label="Service"><span class="nm-chip nm-chip-muted"><?=htmlspecialchars($r['service_type'])?></span></td>
          <td data-label="Requested" style="font-size:0.85rem;color:var(--text-muted)"><?=date('M j, Y', strtotime($r['created_at']))?></td>
          <td data-label="Event Date" style="font-size:0.85rem;color:var(--text-secondary)"><?=$r['requested_date'] ? date('M j, Y', strtotime($r['requested_date'])) : '—'?></td>
          <td data-label="Status"><span class="nm-status nm-status-<?=$r['status']?>"><?=str_replace('_',' ',ucfirst($r['status']))?></span></td>
          <td data-label="Actions">
            <a href="<?=BASE_URL?>/admin/requests/view.php?id=<?=$r['id']?>" class="btn btn-nm-primary btn-sm">View Details</a>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
