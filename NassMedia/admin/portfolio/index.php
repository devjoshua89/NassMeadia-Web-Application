<?php
$pageTitle  = 'Portfolio';
$activePage = 'portfolio';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

// Handle delete
if (isset($_GET['delete']) && hasRole(['super_admin','editor'])) {
    $delId = intval($_GET['delete']);
    $conn->query("DELETE FROM portfolio_projects WHERE id=$delId");
    logActivity('delete_project', "Project ID: $delId");
    header('Location: ' . BASE_URL . '/admin/portfolio/index.php?msg=deleted'); exit;
}

// Handle featured toggle
if (isset($_GET['toggle_featured'])) {
    $tid = intval($_GET['toggle_featured']);
    $conn->query("UPDATE portfolio_projects SET featured = NOT featured WHERE id=$tid");
    header('Location: ' . BASE_URL . '/admin/portfolio/index.php'); exit;
}

$cat = sanitize($_GET['cat'] ?? 'all');
$p_line = sanitize($_GET['line'] ?? 'all');
$search = sanitize($_GET['q'] ?? '');

$where = '1=1';
if ($cat !== 'all') $where .= " AND category='$cat'";
if ($p_line !== 'all') $where .= " AND product_line='$p_line'";
if ($search) $where .= " AND title LIKE '%".mysqli_real_escape_string($conn,$search)."%'";

$projects = $conn->query("SELECT * FROM portfolio_projects WHERE $where ORDER BY order_num ASC, created_at DESC")->fetch_all(MYSQLI_ASSOC);

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="nm-admin-page-header">
  <h1><i class="bi bi-images me-2" style="color:var(--accent)"></i>Portfolio</h1>
  <a href="<?=BASE_URL?>/admin/portfolio/create.php" class="btn btn-nm-primary">
    <i class="bi bi-plus-lg me-2"></i>Add Project
  </a>
</div>

<?php if(isset($_GET['msg'])): ?>
<div class="alert alert-success mb-4"><i class="bi bi-check-circle me-2"></i>
  <?= ['saved'=>'Project saved!','deleted'=>'Project deleted.','updated'=>'Project updated!'][$_GET['msg']] ?? 'Done!' ?>
</div>
<?php endif; ?>

<!-- Filters -->
<div class="nm-admin-panel mb-4">
  <div class="nm-admin-panel-body" style="padding:1rem 1.25rem">
    <form method="GET" class="d-flex gap-2 flex-wrap align-items-end nm-auto-search">
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Search</label>
        <input type="text" class="form-control form-control-sm" name="q" placeholder="Search projects…" value="<?=htmlspecialchars($search)?>" autofocus onfocus="var val=this.value; this.value=''; this.value=val;">
      </div>
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Category</label>
        <select class="form-select form-select-sm" name="cat">
          <option value="all" <?=$cat==='all'?'selected':''?>>All Categories</option>
          <option value="documentary" <?=$cat==='documentary'?'selected':''?>>Documentary</option>
          <option value="photography" <?=$cat==='photography'?'selected':''?>>Photography</option>
          <option value="drone" <?=$cat==='drone'?'selected':''?>>Drone</option>
          <option value="films" <?=$cat==='films'?'selected':''?>>Films</option>
          <option value="events" <?=$cat==='events'?'selected':''?>>Events</option>
        </select>
      </div>
      <div>
        <label class="form-label mb-1" style="font-size:0.75rem">Production Line</label>
        <select class="form-select form-select-sm" name="line">
          <option value="all" <?=$p_line==='all'?'selected':''?>>All Lines</option>
          <option value="none" <?=$p_line==='none'?'selected':''?>>Standard</option>
          <option value="happily_together" <?=$p_line==='happily_together'?'selected':''?>>Happily Together</option>
          <option value="happily_together_studios" <?=$p_line==='happily_together_studios'?'selected':''?>>Happily Together Studios</option>
        </select>
      </div>
      <?php if($search||$cat!=='all'||$p_line!=='all'): ?><a href="<?=BASE_URL?>/admin/portfolio/index.php" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
    </form>
  </div>
</div>

<!-- Table -->
<div class="nm-admin-panel">
  <div style="overflow-x:auto">
    <table class="table mb-0">
      <thead>
        <tr>
          <th style="width:60px">Thumb</th>
          <th>Title</th>
          <th>Category</th>
          <th>Production Line</th>
          <th>Client</th>
          <th>Year</th>
          <th>Featured</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($projects)): ?>
        <tr><td colspan="8" class="text-center py-5" style="color:var(--text-muted)">
          <i class="bi bi-images" style="font-size:2rem;display:block;margin-bottom:0.5rem;opacity:0.3"></i>
          No projects found. <a href="<?=BASE_URL?>/admin/portfolio/create.php">Add your first project</a>
        </td></tr>
        <?php else: foreach($projects as $p): ?>
        <tr>
          <td data-label="Thumb">
            <?php if($p['thumbnail']): ?>
            <?php $thumbUrl = (strpos($p['thumbnail'], 'http') === 0) ? $p['thumbnail'] : UPLOAD_URL . $p['thumbnail']; ?>
            <img src="<?= $thumbUrl ?>" style="width:48px;height:36px;object-fit:cover;border-radius:var(--radius-sm)">
            <?php else: ?>
            <div style="width:48px;height:36px;background:var(--bg-elevated);border-radius:var(--radius-sm);display:grid;place-items:center"><i class="bi bi-image" style="color:var(--text-muted);font-size:0.8rem"></i></div>
            <?php endif; ?>
          </td>
          <td data-label="Title">
            <span style="font-weight:600;color:var(--text-primary)"><?=htmlspecialchars($p['title'])?></span>
          </td>
          <td data-label="Category"><span class="nm-chip nm-chip-muted"><?=ucfirst($p['category'])?></span></td>
          <td data-label="Line">
            <?php if($p['product_line'] === 'happily_together'): ?>
              <span class="badge" style="background:rgba(74, 222, 128, 0.1); color:#4ade80; border:1px solid rgba(74, 222, 128, 0.2)">Happily Together</span>
            <?php elseif($p['product_line'] === 'happily_together_studios'): ?>
              <span class="badge" style="background:rgba(229, 9, 20, 0.1); color:var(--accent); border:1px solid var(--border_accent)">Happily Together Studios</span>
            <?php else: ?>
              <span class="text-muted small">—</span>
            <?php endif; ?>
          </td>
          <td data-label="Client" style="color:var(--text-muted);font-size:0.85rem"><?=htmlspecialchars($p['client']??'—')?></td>
          <td data-label="Year" style="color:var(--text-muted);font-size:0.85rem"><?=$p['year']??'—'?></td>
          <td data-label="Featured">
            <a href="?toggle_featured=<?=$p['id']?>" class="nm-toggle" title="Toggle Featured">
              <span class="nm-toggle-track" style="<?=$p['featured']?'background:rgba(34,197,94,0.2);border-color:rgba(34,197,94,0.5)':''?>">
                <span style="position:absolute;top:2px;<?=$p['featured']?'left:20px;background:#22c55e':'left:2px;background:var(--text-muted)'?>;width:16px;height:16px;border-radius:50%;transition:all 0.25s"></span>
              </span>
            </a>
          </td>
          <td data-label="Actions">
            <div class="d-flex gap-1">
              <a href="<?=BASE_URL?>/admin/portfolio/edit.php?id=<?=$p['id']?>" class="btn btn-ghost btn-sm" title="Edit Info">
                <i class="bi bi-pencil"></i>
              </a>
              <a href="<?=BASE_URL?>/admin/portfolio/media.php?project_id=<?=$p['id']?>" class="btn btn-ghost btn-sm" title="Manage Media">
                <i class="bi bi-play-btn"></i>
              </a>
              <a href="<?=BASE_URL?>/project-detail.php?slug=<?=$p['slug']?>" target="_blank" class="btn btn-ghost btn-sm" title="Preview">
                <i class="bi bi-eye"></i>
              </a>
              <a href="?delete=<?=$p['id']?>" class="btn btn-ghost btn-sm text-danger" title="Delete"
                 onclick="return confirm('Delete this project? This cannot be undone.')">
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
