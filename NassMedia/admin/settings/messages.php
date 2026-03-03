<?php
$pageTitle  = 'Messages';
$activePage = 'messages';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Handle status updates
if (isset($_GET['mark_read'])) {
    $mid = intval($_GET['mark_read']);
    $conn->query("UPDATE contact_messages SET status='read' WHERE id=$mid");
    header('Location: messages.php'); exit;
}

if (isset($_GET['delete'])) {
    $mid = intval($_GET['delete']);
    $conn->query("DELETE FROM contact_messages WHERE id=$mid");
    logActivity('delete_message', "Message ID: $mid");
    header('Location: messages.php?msg=deleted'); exit;
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-chat-left-text me-2" style="color:var(--accent)"></i>Messages</h1>
</div>

<?php if(isset($_GET['msg'])): ?>
<div class="alert alert-success mb-4"><i class="bi bi-check-circle me-2"></i> Message deleted.</div>
<?php endif; ?>

<div class="nm-admin-panel">
  <div style="overflow-x:auto">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Sender</th>
          <th>Subject</th>
          <th>Message Snippet</th>
          <th>Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($messages)): ?>
        <tr><td colspan="6" class="text-center py-5" style="color:var(--text-muted)">No messages yet.</td></tr>
        <?php else: foreach($messages as $m): ?>
        <tr style="<?=$m['status']==='unread'?'background:rgba(229,9,20,0.03)':''?>">
          <td data-label="Sender">
            <div style="font-weight:600;color:var(--text-primary)"><?=htmlspecialchars($m['name'])?></div>
            <div style="font-size:0.75rem;color:var(--text-muted)"><?=htmlspecialchars($m['email'])?></div>
          </td>
          <td data-label="Subject" style="font-size:0.875rem;font-weight:<?=$m['status']==='unread'?'700':'400'?>"><?=htmlspecialchars($m['subject'] ?: '(No Subject)')?></td>
          <td data-label="Message" style="max-width:300px;font-size:0.85rem;color:var(--text-secondary);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            <?=htmlspecialchars($m['message'])?>
          </td>
          <td data-label="Date" style="font-size:0.8rem;color:var(--text-muted)"><?=date('M j, Y', strtotime($m['created_at']))?></td>
          <td data-label="Status">
            <span class="nm-status nm-status-<?=$m['status']?>"><?=ucfirst($m['status'])?></span>
          </td>
          <td data-label="Actions">
            <div class="d-flex gap-1">
              <?php if($m['status']==='unread'): ?>
              <a href="?mark_read=<?=$m['id']?>" class="btn btn-ghost btn-sm" title="Mark as Read"><i class="bi bi-check2-all"></i></a>
              <?php endif; ?>
              <button class="btn btn-ghost btn-sm" onclick="viewMessage(<?=htmlspecialchars(json_encode($m))?>)"><i class="bi bi-eye"></i></button>
              <a href="?delete=<?=$m['id']?>" class="btn btn-ghost btn-sm text-danger" onclick="return confirm('Delete this message?')"><i class="bi bi-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Message Modal -->
<div class="modal fade" id="msgModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-card border-border">
      <div class="modal-header border-border">
        <h5 class="modal-title" id="msgSubject">Message</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="small text-muted d-block">From</label>
          <span id="msgFrom" class="fw-bold"></span> (<span id="msgEmail" class="text-secondary"></span>)
        </div>
        <div class="mb-3">
          <label class="small text-muted d-block">Date</label>
          <span id="msgDate"></span>
        </div>
        <hr class="border-border">
        <div id="msgText" style="white-space:pre-wrap;line-height:1.6;color:var(--text-primary)"></div>
      </div>
      <div class="modal-footer border-border">
        <a href="" id="replyBtn" class="btn btn-nm-primary">Reply via Email</a>
        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
function viewMessage(m) {
  document.getElementById('msgSubject').innerText = m.subject || 'No Subject';
  document.getElementById('msgFrom').innerText = m.name;
  document.getElementById('msgEmail').innerText = m.email;
  document.getElementById('msgDate').innerText = new Date(m.created_at).toLocaleString();
  document.getElementById('msgText').innerText = m.message;
  document.getElementById('replyBtn').href = 'mailto:' + m.email + '?subject=Re: ' + encodeURIComponent(m.subject || '');
  
  const modal = new bootstrap.Modal(document.getElementById('msgModal'));
  modal.show();
}
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>