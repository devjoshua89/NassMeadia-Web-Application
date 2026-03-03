<?php
$pageTitle  = 'Training Programs';
$activePage = 'training';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Handle delete
if (isset($_GET['delete']) && hasRole(['super_admin'])) {
    $delId = intval($_GET['delete']);
    $conn->query("DELETE FROM trainings WHERE id=$delId");
    logActivity('delete_training', "Training ID: $delId");
    header('Location: index.php?msg=deleted'); exit;
}

$trainings = $conn->query("SELECT t.*, (SELECT COUNT(*) FROM training_registrations WHERE training_id=t.id) as reg_count FROM trainings t ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-mortarboard me-2" style="color:var(--accent)"></i>Training Programs</h1>
  <a href="<?=BASE_URL?>/admin/training/create.php" class="btn btn-nm-primary">
    <i class="bi bi-plus-lg me-2"></i>Add Program
  </a>
</div>

<div class="nm-admin-panel">
  <div style="overflow-x:auto">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Program Title</th>
          <th>Duration</th>
          <th>Fee</th>
          <th>Registrations</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($trainings)): ?>
        <tr><td colspan="6" class="text-center py-5" style="color:var(--text-muted)">No training programs found.</td></tr>
        <?php else: foreach($trainings as $t): ?>
        <tr>
          <td style="font-weight:600;color:var(--text-primary)"><?=htmlspecialchars($t['title'])?></td>
          <td style="color:var(--text-secondary)"><?=htmlspecialchars($t['duration'] ?? '—')?></td>
          <td style="color:var(--text-secondary)"><?=htmlspecialchars($t['fee'] ?? 'Free')?></td>
          <td><a href="registrants.php?id=<?=$t['id']?>" class="nm-chip nm-chip-muted"><?=$t['reg_count']?> Registered</a></td>
          <td><span class="nm-status <?=$t['visible']?'nm-status-published':'nm-status-draft'?>"><?=$t['visible']?'Active':'Inactive'?></span></td>
          <td>
            <div class="d-flex gap-1">
              <a href="edit.php?id=<?=$t['id']?>" class="btn btn-ghost btn-sm"><i class="bi bi-pencil"></i></a>
              <a href="registrants.php?id=<?=$t['id']?>" class="btn btn-ghost btn-sm"><i class="bi bi-people"></i></a>
              <a href="?delete=<?=$t['id']?>" class="btn btn-ghost btn-sm text-danger" onclick="return confirm('Delete this program?')"><i class="bi bi-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
