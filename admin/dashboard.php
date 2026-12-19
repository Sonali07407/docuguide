<?php
// Admin dashboard &mdash; stats + pending feedback
$adminTitle = 'Dashboard';
require __DIR__ . '/_layout_start.php';

$newFb = $pdo->query(
    "SELECT f.feedbackId, f.message, f.submissionDate, u.name
     FROM FEEDBACK f LEFT JOIN USER u ON f.userId = u.userId
     WHERE f.status = 'New' ORDER BY f.submissionDate DESC LIMIT 5"
)->fetchAll();

$recentDocs = $pdo->query(
    "SELECT d.documentId, d.documentName, d.lastReviewedDate, c.categoryName
     FROM DOCUMENT d JOIN CATEGORY c ON d.categoryId = c.categoryId
     ORDER BY d.lastReviewedDate DESC LIMIT 5"
)->fetchAll();
?>

<h1>Dashboard</h1>
<p class="sub">Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>. Here is what is happening in DocuGuide.</p>

<div class="stat-grid">
  <div class="stat"><b><?= $stats['docs'] ?></b><span>Document guides</span></div>
  <div class="stat"><b><?= $stats['cats'] ?></b><span>Categories</span></div>
  <div class="stat"><b><?= $stats['users'] ?></b><span>Registered users</span></div>
  <div class="stat"><b><?= $stats['feedback'] ?></b><span>Pending feedback</span></div>
</div>

<div class="fb-grid">
  <div class="panel" style="margin:0;">
    <h2>New feedback</h2>
    <?php if (empty($newFb)): ?>
      <p class="muted">No pending feedback.</p>
    <?php endif; ?>
    <?php foreach ($newFb as $f): ?>
      <div class="fb-item">
        <span class="badge new">New</span>
        <p style="margin-top:8px; font-size:15px;"><?= htmlspecialchars($f['message']) ?></p>
        <div class="who">
          <?= htmlspecialchars($f['name'] ?: 'Anonymous') ?> &middot; <?= htmlspecialchars($f['submissionDate']) ?>
          &nbsp;&middot;&nbsp; <a href="feedback.php">Review &rarr;</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="panel" style="margin:0;">
    <h2>Recently reviewed guides</h2>
    <ul class="facts">
      <?php foreach ($recentDocs as $d): ?>
        <li>
          <span class="k"><?= htmlspecialchars($d['lastReviewedDate']) ?></span>
          <span class="v">
            <a href="../document.php?id=<?= (int)$d['documentId'] ?>" target="_blank">
              <?= htmlspecialchars($d['documentName']) ?>
            </a>
            <span class="muted"> &middot; <?= htmlspecialchars($d['categoryName']) ?></span>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<?php require __DIR__ . '/_layout_end.php'; ?>
