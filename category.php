<?php
// category.php &mdash; all documents in one category (Design A)
require 'config/db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM CATEGORY WHERE categoryId = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT documentId, documentName, description
     FROM DOCUMENT WHERE categoryId = ? ORDER BY documentName"
);
$stmt->execute([$id]);
$docs = $stmt->fetchAll();

$page_title = $category['categoryName'];
require 'includes/header.php';
?>

<div class="guide-head">
  <div class="wrap">
    <p class="crumb"><a href="index.php">Home</a> &nbsp;/&nbsp;
       <a href="index.php#categories">Documents</a> &nbsp;/&nbsp;
       <?= htmlspecialchars($category['categoryName']) ?></p>
    <div class="guide-meta">
      <span class="tag"><?= count($docs) ?> guide<?= count($docs) === 1 ? '' : 's' ?></span>
    </div>
    <h1><?= htmlspecialchars($category['categoryName']) ?></h1>
    <p class="muted" style="max-width:680px; font-size:16px;"><?= htmlspecialchars($category['description']) ?></p>
  </div>
</div>

<section style="padding-top:28px;">
  <div class="wrap">
    <?php if (empty($docs)): ?>
      <div class="empty"><span style="font-size:34px;">&#128193;</span><br>No guides in this category yet.</div>
    <?php endif; ?>

    <?php foreach ($docs as $d): ?>
      <a class="doc" href="document.php?id=<?= (int)$d['documentId'] ?>">
        <div>
          <span class="tag"><?= htmlspecialchars($category['categoryName']) ?></span>
          <h3><?= htmlspecialchars($d['documentName']) ?></h3>
          <p><?= htmlspecialchars($d['description']) ?></p>
        </div>
        <span class="go">View Guide &rarr;</span>
      </a>
    <?php endforeach; ?>

    <p style="margin-top:32px;">
      <a class="btn btn-ghost" href="index.php#categories">&larr; All categories</a>
    </p>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
