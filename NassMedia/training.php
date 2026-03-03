<?php
$pageTitle = 'Media Training Programs';
$metaDesc  = 'Professional media training and courses at Nass Media World: Camera Operation, Editing, TV Presentation, Script Writing, Drone Piloting and more.';
require_once __DIR__ . '/includes/functions.php';

$search = sanitize($_GET['q'] ?? '');
$where = "visible=1";
if ($search) {
    $where .= " AND (title LIKE ? OR description LIKE ? OR duration LIKE ?)";
}

if ($search) {
    $stmt = $conn->prepare("SELECT * FROM trainings WHERE $where ORDER BY id ASC");
    $searchParam = "%$search%";
    $stmt->bind_param('sss', $searchParam, $searchParam, $searchParam);
    $stmt->execute();
    $trainings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $result = $conn->query("SELECT * FROM trainings WHERE $where ORDER BY id ASC");
    $trainings = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="nm-page-hero">
  <div class="container">
    <ul class="nm-breadcrumb"><li><a href="<?=BASE_URL?>">Home</a></li><li>Training</li></ul>
    <h1>Media <em style="font-style:normal;color:var(--accent)">Training Programs</em></h1>
    <p>Build your skills with industry professionals. Hands-on learning. Real-world results.</p>
  </div>
</section>

<!-- Why train with us -->
<section class="nm-section-sm" style="background:var(--bg-secondary);border-bottom:1px solid var(--border)">
  <div class="container">
    <div class="row g-4 justify-content-center">
      <?php
      $features=[
        ['icon'=>'people-fill','title'=>'Industry Mentors','desc'=>'Learn from active practitioners'],
        ['icon'=>'camera-video-fill','title'=>'Hands-on Learning','desc'=>'Real equipment, real projects'],
        ['icon'=>'patch-check-fill','title'=>'Certificate Issued','desc'=>'Recognized professional certificate'],
        ['icon'=>'briefcase-fill','title'=>'Career Support','desc'=>'Job placement assistance'],
      ];
      foreach($features as $f): ?>
      <div class="col-6 col-md-3 text-center">
        <div style="width:52px;height:52px;background:var(--accent-glow);border:1px solid var(--border-accent);border-radius:50%;display:grid;place-items:center;margin:0 auto 0.75rem;color:var(--accent);font-size:1.3rem">
          <i class="bi bi-<?=$f['icon']?>"></i>
        </div>
        <h6 style="font-size:0.95rem;font-weight:700;color:var(--text-primary);margin-bottom:0.25rem"><?=$f['title']?></h6>
        <p style="font-size:0.8rem;color:var(--text-muted);margin:0"><?=$f['desc']?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Programs Grid -->
<section class="nm-section">
  <div class="container">
    <div class="row align-items-center mb-5 nm-reveal">
      <div class="col-md-6">
        <div class="nm-section-header mb-md-0" style="text-align:left">
          <span class="nm-overline">Our Programs</span>
          <h2 style="margin-bottom:0">Training <em style="font-style:normal;color:var(--accent)">Courses</em></h2>
        </div>
      </div>
      <div class="col-md-6">
        <form method="GET" class="nm-auto-search d-flex justify-content-md-end">
          <div style="position:relative; width:100%; max-width:400px;">
            <i class="bi bi-search" style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:var(--text-muted)"></i>
            <input type="text" name="q" class="form-control" placeholder="Search courses (editing, camera...)" value="<?=htmlspecialchars($search)?>" 
                   style="padding-left:2.5rem; background:var(--bg-elevated); border-color:var(--border)"
                   autofocus onfocus="var val=this.value; this.value=''; this.value=val;">
          </div>
        </form>
      </div>
    </div>

    <div class="row g-4 nm-stagger">
      <?php if(empty($trainings) && !$search): ?>
        <?php
        $demoTrainings=[
          ['title'=>'Camera Operation & Cinematography','slug'=>'camera-operation','duration'=>'4 Weeks','fee'=>'₦45,000','img'=>'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?w=500&q=80','desc'=>'Master camera operation, composition, and lighting for professional video production.'],
          ['title'=>'Video Editing & Post Production','slug'=>'video-editing','duration'=>'6 Weeks','fee'=>'₦55,000','img'=>'https://images.unsplash.com/photo-1593508512255-86ab42a8e620?w=500&q=80','desc'=>'Learn DaVinci Resolve and Premiere Pro with color grading and audio workflows.'],
          ['title'=>'TV Presentation & Broadcast','slug'=>'tv-presentation','duration'=>'4 Weeks','fee'=>'₦40,000','img'=>'https://images.unsplash.com/photo-1461897104016-0b3b00cc81ee?w=500&q=80','desc'=>'Presenting, voice, diction, field reporting, and broadcast journalism skills.'],
          ['title'=>'Script Writing & Storytelling','slug'=>'script-writing','duration'=>'3 Weeks','fee'=>'₦35,000','img'=>'https://images.unsplash.com/photo-1503389152951-9c3d8d7e4f5e?w=500&q=80','desc'=>'Develop your storytelling voice and script writing for documentary and film.'],
          ['title'=>'Drone Piloting & Aerial Cinematography','slug'=>'drone-piloting','duration'=>'2 Weeks','fee'=>'₦50,000','img'=>'https://images.unsplash.com/photo-1508444845599-5c89863b1c44?w=500&q=80','desc'=>'Safe drone operation, flight regulations, and aerial cinematography techniques.'],
          ['title'=>'Social Media Content Creation','slug'=>'social-media-content','duration'=>'3 Weeks','fee'=>'₦30,000','img'=>'https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?w=500&q=80','desc'=>'Mobile videography, short-form storytelling, and brand content strategy.'],
        ];
        foreach($demoTrainings as $t): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="nm-training-card">
            <div class="nm-training-img"><img src="<?=$t['img']?>" alt="<?=$t['title']?>" loading="lazy"></div>
            <div class="nm-training-body">
              <h3><?=$t['title']?></h3>
              <p><?=$t['desc']?></p>
              <div class="nm-training-meta">
                <span><i class="bi bi-clock"></i><?=$t['duration']?></span>
                <span><i class="bi bi-tag"></i><?=$t['fee']?></span>
              </div>
              <a href="<?=BASE_URL?>/training-detail.php?slug=<?=$t['slug']?>" class="btn btn-nm-primary btn-sm w-100">
                Register Now <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php elseif(empty($trainings) && $search): ?>
        <div class="col-12 text-center py-5 nm-reveal">
          <i class="bi bi-search" style="font-size:3rem; color:var(--text-muted); opacity:0.3; display:block; margin-bottom:1rem"></i>
          <h4 style="color:var(--text-primary)">No courses found</h4>
          <p style="color:var(--text-muted)">We couldn't find any training courses matching "<?=htmlspecialchars($search)?>".</p>
          <a href="<?=BASE_URL?>/training.php" class="btn btn-ghost btn-sm">Clear Search</a>
        </div>
      <?php else: ?>
        <?php foreach($trainings as $t): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="nm-training-card">
            <?php if($t['image']): ?>
            <div class="nm-training-img"><img src="<?=UPLOAD_URL.$t['image']?>" alt="<?=htmlspecialchars($t['title'])?>" loading="lazy"></div>
            <?php endif; ?>
            <div class="nm-training-body">
              <h3><?=htmlspecialchars($t['title'])?></h3>
              <p><?=htmlspecialchars(substr(strip_tags($t['description']),0,100))?>…</p>
              <div class="nm-training-meta">
                <?php if($t['duration']): ?><span><i class="bi bi-clock"></i><?=htmlspecialchars($t['duration'])?></span><?php endif; ?>
                <?php if($t['fee']): ?><span><i class="bi bi-tag"></i><?=htmlspecialchars($t['fee'])?></span><?php endif; ?>
              </div>
              <a href="<?=BASE_URL?>/training-detail.php?slug=<?=$t['slug']?>" class="btn btn-nm-primary btn-sm w-100">
                Learn More & Register <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:var(--bg-secondary);border-top:1px solid var(--border);padding:5rem 0">
  <div class="container text-center nm-reveal">
    <h2 style="font-weight:900;margin-bottom:1rem">Have questions about our <em style="font-style:normal;color:var(--accent)">programs?</em></h2>
    <p style="color:var(--text-secondary);max-width:480px;margin:0 auto 2rem">Contact us and we'll help you find the right training path for your media career goals.</p>
    <a href="<?=BASE_URL?>/contact.php" class="btn btn-nm-primary btn-lg">Get In Touch</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
