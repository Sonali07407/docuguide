<?php
// Admin shared layout: sidebar + header guard
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_admin('../admin/login.php');

$adminTitle = $adminTitle ?? 'Dashboard';
$page_title = 'Admin &mdash; ' . $adminTitle;
require __DIR__ . '/../includes/header.php';

$stats = [
    'docs'     => (int)$pdo->query("SELECT COUNT(*) FROM DOCUMENT")->fetchColumn(),
    'cats'     => (int)$pdo->query("SELECT COUNT(*) FROM CATEGORY")->fetchColumn(),
    'users'    => (int)$pdo->query("SELECT COUNT(*) FROM USER")->fetchColumn(),
    'feedback' => (int)$pdo->query("SELECT COUNT(*) FROM FEEDBACK WHERE status='New'")->fetchColumn(),
];

$active = basename($_SERVER['PHP_SELF']);
function nav_item(string $file, string $label, string $active): string {
    $on = $file === $active ? ' class="on"' : '';
    return "<a href=\"$file\"$on>$label</a>";
}
?>

<div class="admin-shell">
  <aside class="admin-side no-print">
    <h4>Admin Panel</h4>
    <?= nav_item('dashboard.php', 'Dashboard', $active) ?>
    <?= nav_item('documents.php', 'Documents', $active) ?>
    <?= nav_item('categories.php', 'Categories', $active) ?>
    <?= nav_item('feedback.php', 'Feedback', $active) ?>
    <h4 style="margin-top:22px;">Account</h4>
    <a href="../index.php">View website</a>
    <a href="logout.php">Exit Logout</a>
  </aside>
  <main class="admin-main">
