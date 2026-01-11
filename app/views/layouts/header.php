<?php
require_once __DIR__ . '/../../models/Setting.php';
$settings = Setting::get();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($settings['site_name'] ?? 'Website') ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>



<!-- Hero Section -->
<section class="hero">
  <div class="hero-left">
    <?php if (!empty($settings['logo'])): ?>
      <img src="/uploads/<?= htmlspecialchars($settings['logo']) ?>" 
           alt="<?= htmlspecialchars($settings['site_name']) ?>" 
           class="hero-logo">
    <?php else: ?>
      <h1 class="hero-site-name"><?= htmlspecialchars($settings['site_name'] ?? 'Website') ?></h1>
    <?php endif; ?>
  </div>
  
<!-- Navbar -->
<div class="container header">
  <?php include __DIR__ . '/navbar.php'; ?>
</div>

  <div class="hero-content">
    <h2><?= htmlspecialchars($settings['tagline'] ?? '') ?></h2>
  </div>
</section>