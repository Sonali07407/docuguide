<?php
// header.php - Design A (Official GoI portal) + all module navigation
// Force correct character encoding so symbols always render
if (!headers_sent()) { header("Content-Type: text/html; charset=UTF-8"); }
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config/auth.php';

$page_title = $page_title ?? '';
$full_title = $page_title !== '' ? $page_title . ' &middot; DocuGuide' : 'DocuGuide';
$cu = current_user();
$here = basename($_SERVER['PHP_SELF']);
// admin pages live in /admin/ &mdash; assets need ../ prefix
$base = (str_contains($_SERVER['PHP_SELF'], '/admin/') || str_contains($_SERVER['PHP_SELF'], '\\admin\\')) ? '../' : '';

// detect active top-level link
function nav_active(string $file): string {
    global $here;
    $map = [
        'index.php'   => ['index.php', 'category.php', 'document.php'],
        'eligibility.php' => ['eligibility.php'],
        'checklist.php'   => ['checklist.php'],
        'feedback.php'    => ['feedback.php'],
    ];
    $files = $map[$file] ?? [$file];
    return in_array($here, $files, true) ? ' class="active"' : '';
}

$emblem_svg = <<<SVG
<svg class="emblem" viewBox="0 0 60 70" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="National Emblem">
  <circle cx="30" cy="22" r="13" stroke="#0b1f5c" stroke-width="2"/>
  <path d="M22 22c0-4 3-7 8-7s8 3 8 7" stroke="#0b1f5c" stroke-width="1.6"/>
  <circle cx="26" cy="20" r="1.4" fill="#0b1f5c"/>
  <circle cx="34" cy="20" r="1.4" fill="#0b1f5c"/>
  <path d="M27 26c2 1.5 4 1.5 6 0" stroke="#0b1f5c" stroke-width="1.6" stroke-linecap="round"/>
  <path d="M14 36h32" stroke="#0b1f5c" stroke-width="2" stroke-linecap="round"/>
  <path d="M17 40h26" stroke="#0b1f5c" stroke-width="2" stroke-linecap="round"/>
  <path d="M20 44h20" stroke="#0b1f5c" stroke-width="2" stroke-linecap="round"/>
  <rect x="16" y="48" width="28" height="6" rx="1" stroke="#0b1f5c" stroke-width="2"/>
  <path d="M22 54v6M30 54v6M38 54v6" stroke="#0b1f5c" stroke-width="2"/>
  <rect x="14" y="60" width="32" height="5" rx="1" stroke="#0b1f5c" stroke-width="2"/>
</svg>
SVG;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($full_title) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <div class="wrap">
    <div class="left">
      <span class="flag"><i></i><i></i><i></i></span>
      <span>An Official Government of India Initiative</span>
    </div>
    <div class="right">
      <span>English &#9662;</span>
      <span class="hide-sm">? Help</span>
      <span class="hide-sm">Accessibility</span>
      <span class="fontsize"><b onclick="setFontScale(1)">A</b> <b onclick="setFontScale(1.1)">A+</b> <b onclick="setFontScale(1.2)">A++</b></span>
    </div>
  </div>
</div>

<!-- HEADER -->
<header class="site">
  <div class="header-inner">
    <a class="brand" href="<?= $base ?>index.php">
      <?= $emblem_svg ?>
      <span class="txt">
        <b><span class="d">Docu</span><span class="g">Guide</span></b>
        <small>Your Official Guide to Government Documents</small>
      </span>
    </a>

    <nav class="mainnav">
      <a href="<?= $base ?>index.php"<?= nav_active('index.php') ?>>Home</a>
      <div class="drop">
        <a href="<?= $base ?>index.php#categories">Documents <span class="caret"></span></a>
        <div class="menu">
          <a href="<?= $base ?>category.php?id=1">Identity Documents</a>
          <a href="<?= $base ?>category.php?id=2">Property Documents</a>
          <a href="<?= $base ?>category.php?id=3">Vehicle Documents</a>
          <a href="<?= $base ?>category.php?id=4">Business Documents</a>
          <a href="<?= $base ?>category.php?id=5">Health Documents</a>
          <a href="<?= $base ?>category.php?id=6">Education Documents</a>
        </div>
      </div>
      <div class="drop">
        <a href="<?= $base ?>index.php#tools">Services <span class="caret"></span></a>
        <div class="menu">
          <a href="<?= $base ?>eligibility.php">Eligibility Checker</a>
          <a href="<?= $base ?>index.php#guides">Document Checklist</a>
          <a href="<?= $base ?>index.php#guides">All Guides</a>
        </div>
      </div>
      <a href="<?= $base ?>eligibility.php"<?= nav_active('eligibility.php') ?>>Eligibility</a>
      <a href="<?= $base ?>feedback.php"<?= nav_active('feedback.php') ?>>Feedback</a>
      <a href="<?= $base ?>admin/login.php">Admin</a>
      <a href="<?= $base ?>index.php#contact">Contact Us</a>
    </nav>

    <div class="head-actions">
      <?php if ($cu && is_admin()): ?>
        <a class="btn-login" href="<?= $base ?>admin/dashboard.php">Admin Panel</a>
        <a class="btn-signin" href="<?= $base ?>admin/logout.php">Logout</a>
      <?php elseif ($cu): ?>
        <a class="btn-login" href="<?= $base ?>account.php">My Favourites</a>
        <a class="btn-signin" href="<?= $base ?>account.php"><?= htmlspecialchars(explode(' ', $cu['name'])[0]) ?></a>
      <?php else: ?>
        <a class="btn-login" href="<?= $base ?>login.php">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></svg>
          Login
        </a>
        <a class="btn-signin" href="<?= $base ?>register.php">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg>
          Sign In
        </a>
      <?php endif; ?>
    </div>
  </div>
</header>

<script>
function setFontScale(s){ document.documentElement.style.fontSize = (s*100)+'%'; }
</script>
<main>
