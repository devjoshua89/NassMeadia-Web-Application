<?php
$pageTitle  = 'Request Details';
$activePage = 'requests';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM service_requests WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$request = $stmt->get_result()->fetch_assoc();

if (!$request) { header('Location: index.php'); exit; }

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = sanitize($_POST['status'] ?? 'pending');
    $stmt = $conn->prepare("UPDATE service_requests SET status=? WHERE id=?");
    $stmt->bind_param('si', $newStatus, $id);
    if ($stmt->execute()) {
        logActivity('update_request_status', "Request ID: $id to $newStatus");
        header("Location: view.php?id=$id&msg=updated"); exit;
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <div class="d-flex align-items-center gap-3">
    <a href="<?=BASE_URL?>/admin/requests/index.php" class="btn btn-ghost btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h1>Request #<?=$id?></h1>
  </div>
  <div class="d-flex gap-2">
    <span class="nm-status nm-status-<?=$request['status']?>"><?=str_replace('_',' ',ucfirst($request['status']))?></span>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="nm-admin-panel mb-4">
      <div class="nm-admin-panel-header">Request Information</div>
      <div class="nm-admin-panel-body">
        <div class="row g-4">
          <div class="col-md-6">
            <label class="form-label text-muted small text-uppercase">Client Name</label>
            <p class="mb-0 fw-bold"><?=htmlspecialchars($request['name'])?></p>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted small text-uppercase">Email Address</label>
            <p class="mb-0"><?=htmlspecialchars($request['email'])?></p>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted small text-uppercase">Phone Number</label>
            <p class="mb-0"><?=htmlspecialchars($request['phone'] ?? '—')?></p>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted small text-uppercase">Service Type</label>
            <p class="mb-0"><span class="nm-chip nm-chip-accent"><?=htmlspecialchars($request['service_type'])?></span></p>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted small text-uppercase">Event Date</label>
            <p class="mb-0"><?=$request['requested_date'] ? date('F j, Y', strtotime($request['requested_date'])) : '—'?></p>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted small text-uppercase">Location</label>
            <p class="mb-0"><?=htmlspecialchars($request['location'] ?? '—')?></p>
          </div>
          <div class="col-md-6">
            <label class="form-label text-muted small text-uppercase">Budget Range</label>
            <p class="mb-0"><?=htmlspecialchars($request['budget_range'] ?? '—')?></p>
          </div>
          <div class="col-12">
            <label class="form-label text-muted small text-uppercase">Message / Project Brief</label>
            <div class="p-3 bg-elevated rounded border border-border" style="white-space:pre-wrap;font-size:0.9rem">
              <?=htmlspecialchars($request['message'] ?? 'No message provided.')?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="nm-admin-panel mb-4">
      <div class="nm-admin-panel-header">Management</div>
      <div class="nm-admin-panel-body">
        <form method="POST">
          <div class="mb-4">
            <label class="form-label">Update Status</label>
            <select name="status" class="form-select">
              <option value="pending" <?=$request['status']==='pending'?'selected':''?>>Pending</option>
              <option value="in_progress" <?=$request['status']==='in_progress'?'selected':''?>>In Progress</option>
              <option value="completed" <?=$request['status']==='completed'?'selected':''?>>Completed</option>
              <option value="cancelled" <?=$request['status']==='cancelled'?'selected':''?>>Cancelled</option>
            </select>
          </div>
          <button type="submit" name="update_status" class="btn btn-nm-primary w-100">Update Request</button>
        </form>
      </div>
    </div>

    <div class="nm-admin-panel">
      <div class="nm-admin-panel-header">Attachments</div>
      <div class="nm-admin-panel-body">
        <?php if($request['attachment_path']): ?>
        <a href="<?=UPLOAD_URL.$request['attachment_path']?>" target="_blank" class="btn btn-outline-nm btn-sm w-100">
          <i class="bi bi-download me-2"></i>Download File
        </a>
        <?php else: ?>
        <p class="text-muted small mb-0">No attachments uploaded.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
