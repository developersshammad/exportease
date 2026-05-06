<?php
// Shared header / sidebar template
// Usage: include this at the top of every dashboard page
// Variables expected: $pageTitle, $activePage
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$currentUser = getCurrentUser();
$flash = getFlash();
$userInitial = $currentUser ? strtoupper(substr($currentUser['name'], 0, 1)) : 'G';
$isAdminUser = isAdmin();

$navItems = [
  ['href' => BASE_URL . '/dashboard.php',   'icon' => '🏠', 'label' => 'Dashboard',    'page' => 'dashboard'],
  ['href' => BASE_URL . '/export.php',      'icon' => '📦', 'label' => 'New Export',   'page' => 'export'],
  ['href' => BASE_URL . '/history.php',     'icon' => '📋', 'label' => 'My History',   'page' => 'history'],
  ['href' => BASE_URL . '/documents.php',   'icon' => '📄', 'label' => 'Documents',    'page' => 'documents'],
];
$adminItems = [
    ['href' => 'index.php',          'icon' => '⚙️', 'label' => 'Admin Panel',  'page' => 'admin'],
    ['href' => 'products.php',       'icon' => '🛍️', 'label' => 'Products',     'page' => 'admin-products'],
    ['href' => 'countries.php',      'icon' => '🌍', 'label' => 'Countries',    'page' => 'admin-countries'],
    ['href' => 'tax_rules.php',      'icon' => '💰', 'label' => 'Tax Rules',    'page' => 'admin-tax'],
    ['href' => 'export_docs.php',    'icon' => '📑', 'label' => 'Doc Templates','page' => 'admin-docs'],
    ['href' => 'users.php',          'icon' => '👥', 'label' => 'Users',        'page' => 'admin-users'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= sanitize($pageTitle ?? 'Dashboard') ?> — ExportEase</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <?= $extraHead ?? '' ?>
</head>
<body>
<div class="app-layout">

  <!-- Sidebar overlay (mobile) -->
  <div class="sidebar-overlay"></div>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-logo">
        <div class="brand-icon">🚢</div>
        <div class="brand-text">
          <div class="name">ExportEase</div>
          <div class="tagline">Global Trade Simplified</div>
        </div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-label">Main</div>
      <?php foreach ($navItems as $item): ?>
      <a href="<?= $item['href'] ?>" class="nav-link <?= ($activePage ?? '') === $item['page'] ? 'active' : '' ?>">
        <span><?= $item['icon'] ?></span>
        <span><?= $item['label'] ?></span>
      </a>
      <?php endforeach; ?>

      <?php if ($isAdminUser): ?>
      <div class="nav-label">Admin</div>
      <?php foreach ($adminItems as $item): ?>
      <a href="<?= $item['href'] ?>" class="nav-link <?= ($activePage ?? '') === $item['page'] ? 'active' : '' ?>">
        <span><?= $item['icon'] ?></span>
        <span><?= $item['label'] ?></span>
      </a>
      <?php endforeach; ?>
      <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
      <?php if ($currentUser): ?>
      <div class="user-card">
        <div class="user-avatar"><?= $userInitial ?></div>
        <div class="user-info">
          <div class="u-name"><?= sanitize(explode(' ', $currentUser['name'])[0]) ?></div>
          <div class="u-role"><?= $currentUser['role'] ?></div>
        </div>
      </div>
      <a href="<?= BASE_URL ?>/logout.php" class="nav-link" style="margin-top:8px;color:rgba(255,255,255,0.5);">
        <span>🚪</span><span>Sign Out</span>
      </a>
      <?php else: ?>
      <a href="<?= BASE_URL ?>/login.php" class="btn btn-pink" style="width:100%;justify-content:center;">Sign In</a>
      <?php endif; ?>
    </div>
  </aside>

  <!-- Main -->
  <div class="main-content">
    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left" style="display:flex;align-items:center;gap:14px;">
        <button class="mobile-menu-btn">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <div>
          <h1><?= sanitize($pageTitle ?? 'Dashboard') ?></h1>
          <p><?= sanitize($pageSubtitle ?? date('l, F j, Y')) ?></p>
        </div>
      </div>
      <div class="topbar-right">
        <a href="<?= BASE_URL ?>/export.php" class="btn btn-pink btn-sm">+ New Export</a>
        <?php if ($currentUser): ?>
        <div class="user-avatar" style="width:36px;height:36px;font-size:14px;"><?= $userInitial ?></div>
        <?php endif; ?>
      </div>
    </header>

    <!-- Flash messages -->
    <?php if ($flash): ?>
    <div style="padding:16px 32px 0;">
      <div class="alert alert-<?= $flash['type'] ?>">
        <?= sanitize($flash['message']) ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="page-body">
