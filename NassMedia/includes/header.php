<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= $metaDesc ?? 'Nass Media World — Documentary Filmmaking, Photography, Drone Coverage & Media Training in Nigeria.' ?>">
  <meta name="keywords" content="media production Nigeria, documentary filmmaking, photography, drone coverage, media training">
  <meta name="author" content="Nass Media World">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Nass Media World">
  <meta property="og:title" content="<?= $pageTitle ?? SITE_NAME ?>">
  <meta property="og:description" content="<?= $metaDesc ?? 'Cinematic Storytelling. Visual Excellence.' ?>">
  <title><?= isset($pageTitle) ? $pageTitle . ' — ' . SITE_NAME : SITE_NAME . ' | ' . SITE_TAGLINE ?></title>

  <!-- Bootstrap 5 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Theme -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/theme.css">
  <?php if(isset($extraCss)) echo $extraCss; ?>
</head>
<body>

<!-- ── NAVBAR ────────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg fixed-top" id="nm-navbar">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>">
      NASS<span>MEDIA</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nmNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nmNav">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link <?= $currentPage==='index'?'active':'' ?>" href="<?= BASE_URL ?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage==='about'?'active':'' ?>" href="<?= BASE_URL ?>/about.php">About</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= in_array($currentPage,['services','service-detail'])?'active':'' ?>"
             href="#" data-bs-toggle="dropdown">Services</a>
          <ul class="dropdown-menu">
            <?php foreach(getServices(true) as $svc): ?>
            <li>
              <a class="dropdown-item" href="<?= BASE_URL ?>/service-detail.php?slug=<?= $svc['slug'] ?>">
                <?= htmlspecialchars($svc['title']) ?>
              </a>
            </li>
            <?php endforeach; ?>
            <li><hr class="dropdown-divider" style="border-color:var(--border)"></li>
            <li><a class="dropdown-item" href="<?= BASE_URL ?>/services.php">All Services</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= in_array($currentPage,['films','project-detail']) && isset($project) && $project['product_line'] !== 'none' ? 'active' : ($currentPage==='films'?'active':'') ?>"
             href="<?= BASE_URL ?>/films.php">Film Production</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= in_array($currentPage,['portfolio','project-detail']) && (!isset($project) || $project['product_line'] === 'none') ? 'active' : ($currentPage==='portfolio'?'active':'') ?>"
             href="<?= BASE_URL ?>/portfolio.php">Portfolio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= in_array($currentPage,['training','training-detail'])?'active':'' ?>"
             href="<?= BASE_URL ?>/training.php">Training</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= in_array($currentPage,['blog','blog-post'])?'active':'' ?>"
             href="<?= BASE_URL ?>/blog.php">Blog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage==='contact'?'active':'' ?>"
             href="<?= BASE_URL ?>/contact.php">Contact</a>
        </li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <button id="nm-theme-toggle" class="btn btn-ghost btn-sm" style="width:36px;height:36px;padding:0;display:grid;place-items:center;border-radius:50%">
          <i class="bi bi-sun-fill"></i>
        </button>
        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-nm-primary btn-sm">Book a Service</a>
      </div>
    </div>
  </div>
</nav>
<!-- ── END NAVBAR ────────────────────────────────────── -->
