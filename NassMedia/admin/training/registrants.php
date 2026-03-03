<?php
$pageTitle  = 'Training Registrations';
$activePage = 'training';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$trainingId = intval($_GET['id'] ?? 0);
$search = sanitize($_GET['q'] ?? '');

$where = "1=1";
if ($trainingId) $where .= " AND r.training_id=$trainingId";
if ($search) $where .= " AND (r.participant_name LIKE '%$search%' OR r.email LIKE '%$search%' OR r.phone LIKE '%$search%')";

$registrations = $conn->query("SELECT r.*, t.title as training_title FROM training_registrations r LEFT JOIN trainings t ON r.training_id=t.id WHERE $where ORDER BY r.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Handle status update
if (isset($_GET['id']) && isset($_GET['update_status'])) {
    $regId = intval($_GET['id']);
    $newStatus = sanitize($_GET['update_status']);
    $conn->query("UPDATE training_registrations SET status='$newStatus' WHERE id=$regId");
    header("Location: registrants.php" . ($trainingId ? "?id=$trainingId" : "")); exit;
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-people me-2" style="color:var(--accent)"></i>Training Registrations</h1>
</div>

<!-- Filters -->
<div class="nm-admin-panel mb-4">
  <div class="nm-admin-panel-body" style="padding:1rem 1.25rem">
    <form method="GET" class="d-flex gap-2 flex-wrap align-items-end nm-auto-search">
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Search</label>
        <input type="text" class="form-control form-control-sm" name="q" placeholder="Search registrants…" value="<?=htmlspecialchars($search)?>" autofocus onfocus="var val=this.value; this.value=''; this.value=val;">
      </div>
      <?php if($trainingId): ?><input type="hidden" name="id" value="<?=$trainingId?>"><?php endif; ?>
      <?php if($search): ?><a href="<?=BASE_URL?>/admin/training/registrants.php<?=($trainingId ? "?id=$trainingId" : "")?>" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
    </form>
  </div>
</div>

<div class="nm-admin-panel">
  <div style="overflow-x:auto">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Participant</th>
          <th>Program</th>
          <th>Contact</th>
          <th>Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($registrations)): ?>
        <tr><td colspan="6" class="text-center py-5" style="color:var(--text-muted)">No registrations found.</td></tr>
        <?php else: foreach($registrations as $r): ?>
        <tr>
          <td data-label="Participant" style="font-weight:600;color:var(--text-primary)"><?=htmlspecialchars($r['participant_name'])?></td>
          <td data-label="Program"><span class="nm-chip nm-chip-muted"><?=htmlspecialchars($r['training_title'] ?? 'N/A')?></span></td>
          <td data-label="Contact" style="font-size:0.85rem">
            <div><?=htmlspecialchars($r['email'])?></div>
            <div class="text-muted"><?=htmlspecialchars($r['phone'] ?? '—')?></div>
          </td>
          <td data-label="Date" style="font-size:0.85rem;color:var(--text-muted)"><?=date('M j, Y', strtotime($r['created_at']))?></td>
          <td data-label="Status"><span class="nm-status nm-status-<?=$r['status']?>"><?=ucfirst($r['status'])?></span></td>
          <td data-label="Actions">
            <div class="dropdown">
              <button class="btn btn-ghost btn-sm dropdown-toggle" data-bs-toggle="dropdown">Status</button>
              <ul class="dropdown-menu dropdown-menu-end bg-elevated border-border">
                <li><a class="dropdown-item" href="?id=<?=$r['id']?>&update_status=confirmed">Confirm</a></li>
                <li><a class="dropdown-item text-danger" href="?id=<?=$r['id']?>&update_status=cancelled">Cancel</a></li>
              </ul>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
