<?php
// Module 5: Checklist &mdash; see, tick, print or save what you need
require 'config/db.php';
require 'config/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT d.documentId, d.documentName, d.officialUrl, c.categoryName
     FROM DOCUMENT d JOIN CATEGORY c ON d.categoryId = c.categoryId
     WHERE d.documentId = ?"
);
$stmt->execute([$id]);
$doc = $stmt->fetch();

if (!$doc) {
    header('Location: index.php#guides');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT requirementDescription, proofType FROM REQUIREMENT
     WHERE documentId = ? ORDER BY requirementId"
);
$stmt->execute([$id]);
$proofs = $stmt->fetchAll();

// remember ticks for logged-in users (localStorage handles guests too)
$checked = [];
if (current_user()) {
    // simple session-based ticks (demo); production would use a table
    $checked = $_SESSION['checklist_' . $id] ?? [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle'])) {
    $i = (int)$_POST['toggle'];
    if (isset($checked[$i])) {
        unset($checked[$i]);
    } else {
        $checked[$i] = 1;
    }
    $_SESSION['checklist_' . $id] = $checked;
    header('Location: checklist.php?id=' . $id . '#list');
    exit;
}

$page_title = 'Checklist &mdash; ' . $doc['documentName'];
require 'includes/header.php';

$total = count($proofs);
$done = count(array_intersect_key($checked, array_flip(range(0, max(0, $total - 1)))));
$pct = $total ? round(($done / $total) * 100) : 0;
?>

<div class="guide-head">
  <div class="wrap">
    <p class="crumb">
      <a href="index.php">Home</a> &nbsp;/&nbsp;
      <a href="document.php?id=<?= (int)$doc['documentId'] ?>"><?= htmlspecialchars($doc['documentName']) ?></a> &nbsp;/&nbsp;
      Checklist
    </p>
    <div class="guide-meta">
      <span class="tag">Module 5 &middot; Checklist</span>
      <span class="date"><?= $done ?>/<?= $total ?> ready</span>
    </div>
    <h1><?= htmlspecialchars($doc['documentName']) ?> &mdash; Document Checklist</h1>
    <p class="muted" style="max-width:700px; font-size:16px;">
      Tick each item you already have. Print this page or save it as PDF and carry it with you.
    </p>
  </div>
</div>

<section style="padding-top:30px;" id="list">
  <div class="wrap">

    <div class="check-tools no-print">
      <button class="btn" onclick="window.print()">Print / Save as PDF</button>
      <a class="btn btn-ghost" href="document.php?id=<?= (int)$doc['documentId'] ?>">View full guide</a>
      <a class="btn btn-ghost" href="index.php#guides">All guides</a>
    </div>

    <p class="progress-txt no-print">Progress: <?= $done ?> of <?= $total ?> documents ready (<?= $pct ?>%)</p>
    <div class="progress-wrap no-print">
      <div class="progress-bar" style="width:<?= $pct ?>%"></div>
    </div>

    <?php if (empty($proofs)): ?>
      <div class="alert alert-info">
        No separate proof list for this guide yet &mdash; check
        <a href="document.php?id=<?= (int)$doc['documentId'] ?>">Documents you need</a>.
      </div>
    <?php else: ?>
      <ul class="check-list">
        <?php foreach ($proofs as $i => $p): ?>
          <?php $isOn = isset($checked[$i]); ?>
          <li class="<?= $isOn ? 'checked' : '' ?>">
            <form method="post" style="display:contents;">
              <input type="hidden" name="toggle" value="<?= (int)$i ?>">
              <input type="checkbox" onchange="this.form.submit()" <?= $isOn ? 'checked' : '' ?>>
            </form>
            <span class="desc">
              <b><?= htmlspecialchars($p['requirementDescription']) ?></b>
            </span>
            <span class="ptype"><?= htmlspecialchars($p['proofType']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="panel no-print" style="margin-top:28px;">
      <h2>Before you go</h2>
      <p class="muted" style="font-size:15px;">
        Carry <b>originals</b> plus at least one photocopy of each item.
        Fees and rules can change &mdash; always confirm on
        <a href="<?= htmlspecialchars($doc['officialUrl']) ?>" target="_blank" rel="noopener">
          the official portal</a> before you apply.
      </p>
    </div>

  </div>
</section>

<?php require 'includes/footer.php'; ?>
