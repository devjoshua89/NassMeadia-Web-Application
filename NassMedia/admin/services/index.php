<?php
$pageTitle  = 'Services';
$activePage = 'services';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Handle delete
if (isset($_GET['delete']) && hasRole(['super_admin'])) {
    $delId = intval($_GET['delete']);
    $conn->query("DELETE FROM services WHERE id=$delId");
    logActivity('delete_service', "Service ID: $delId");
    header('Location: ' . BASE_URL . '/admin/services/index.php?msg=deleted'); exit;
}

// Handle visibility toggle
if (isset($_GET['toggle_visible'])) {
    $tid = intval($_GET['toggle_visible']);
    $conn->query("UPDATE services SET visible = NOT visible WHERE id=$tid");
    header('Location: ' . BASE_URL . '/admin/services/index.php'); exit;
}

$search = sanitize($_GET['q'] ?? '');
$where = '1=1';
if ($search) $where .= " AND (title LIKE '%$search%' OR short_desc LIKE '%$search%')";

$services = $conn->query("SELECT * FROM services WHERE $where ORDER BY order_num ASC, created_at DESC")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-camera-video me-2" style="color:var(--accent)"></i>Services</h1>
  <a href="<?=BASE_URL?>/admin/services/create.php" class="btn btn-nm-primary">
    <i class="bi bi-plus-lg me-2"></i>Add Service
  </a>
</div>

<!-- Filters -->
<div class="nm-admin-panel mb-4">
  <div class="nm-admin-panel-body" style="padding:1rem 1.25rem">
    <form method="GET" class="d-flex gap-2 flex-wrap align-items-end nm-auto-search">
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Search</label>
        <input type="text" class="form-control form-control-sm" name="q" placeholder="Search services…" value="<?=htmlspecialchars($search)?>" autofocus onfocus="var val=this.value; this.value=''; this.value=val;">
      </div>
      <?php if($search): ?><a href="<?=BASE_URL?>/admin/services/index.php" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
    </form>
  </div>
</div>

<?php if(isset($_GET['msg'])): ?>
<div class="alert alert-success mb-4">
  <i class="bi bi-check-circle me-2"></i>
  <?= ['saved'=>'Service saved!','deleted'=>'Service deleted.','updated'=>'Service updated!'][$_GET['msg']] ?? 'Done!' ?>
</div>
<?php endif; ?>

<div class="nm-admin-panel">
  <div style="overflow-x:auto">
    <table class="table mb-0">
      <thead>
        <tr>
          <th style="width:60px">Icon</th>
          <th>Title</th>
          <th>Short Description</th>
          <th>Visibility</th>
          <th>Order</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($services)): ?>
        <tr><td colspan="6" class="text-center py-5" style="color:var(--text-muted)">
          No services found. <a href="<?=BASE_URL?>/admin/services/create.php">Add your first service</a>
        </td></tr>
        <?php else: foreach($services as $s): ?>
        <tr>
          <td data-label="Icon">
            <div style="width:40px;height:40px;background:var(--accent-glow);border-radius:var(--radius);display:grid;place-items:center;color:var(--accent)">
              <i class="bi bi-<?=htmlspecialchars($s['icon'])?>"></i>
            </div>
          </td>
          <td data-label="Title" style="font-weight:600;color:var(--text-primary)"><?=htmlspecialchars($s['title'])?></td>
          <td data-label="Description" style="max-width:300px;font-size:0.85rem;color:var(--text-secondary)"><?=htmlspecialchars($s['short_desc'])?></td>
          <td data-label="Visibility">
            <a href="?toggle_visible=<?=$s['id']?>" class="nm-toggle">
              <span class="nm-toggle-track" style="<?=$s['visible']?'background:rgba(34,197,94,0.2);border-color:rgba(34,197,94,0.5)':''?>">
                <span style="position:absolute;top:2px;<?=$s['visible']?'left:20px;background:#22c55e':'left:2px;background:var(--text-muted)'?>;width:16px;height:16px;border-radius:50%;transition:all 0.25s"></span>
              </span>
            </a>
          </td>
          <td data-label="Order" style="color:var(--text-muted)"><?=$s['order_num']?></td>
          <td data-label="Actions">
            <div class="d-flex gap-1">
              <a href="<?=BASE_URL?>/admin/services/edit.php?id=<?=$s['id']?>" class="btn btn-ghost btn-sm" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <a href="?delete=<?=$s['id']?>" class="btn btn-ghost btn-sm text-danger" title="Delete" onclick="return confirm('Delete this service?')">
                <i class="bi bi-trash"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
