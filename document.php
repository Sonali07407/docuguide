<?php
// document.php &mdash; APPLICATION GUIDE (Design A)
require 'config/db.php';
require 'config/auth.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT d.*, c.categoryName
     FROM DOCUMENT d
     JOIN CATEGORY c ON d.categoryId = c.categoryId
     WHERE d.documentId = ?"
);
$stmt->execute([$id]);
$doc = $stmt->fetch();

if (!$doc) {
    header('Location: index.php');
    exit;
}

$cu = current_user();
$faved = false;
if ($cu && $doc) {
    $chk = $pdo->prepare("SELECT 1 FROM FAVOURITE WHERE userId=? AND documentId=?");
    $chk->execute([$cu['id'], $id]);
    $faved = (bool)$chk->fetchColumn();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fav_toggle']) && csrf_check($_POST['csrf'] ?? '')) {
        if ($faved) {
            $pdo->prepare("DELETE FROM FAVOURITE WHERE userId=? AND documentId=?")->execute([$cu['id'], $id]);
            $_SESSION['flash'] = 'Removed from favourites.';
        } else {
            $pdo->prepare("INSERT IGNORE INTO FAVOURITE (userId, documentId, savedDate) VALUES (?,?,CURDATE())")
                ->execute([$cu['id'], $id]);
            $_SESSION['flash'] = 'Saved to your favourites!';
        }
        header('Location: document.php?id=' . $id);
        exit;
    }
}


$stmt = $pdo->prepare(
    "SELECT requirementDescription, proofType FROM REQUIREMENT WHERE documentId = ?"
);
$stmt->execute([$id]);
$proofs = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT stepNumber, instruction FROM APPLICATION_STEP
     WHERE documentId = ? ORDER BY stepNumber"
);
$stmt->execute([$id]);
$steps = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT question, answer FROM FAQ WHERE documentId = ?"
);
$stmt->execute([$id]);
$faqs = $stmt->fetchAll();

$page_title = $doc['documentName'];
require 'includes/header.php';

$host = parse_url($doc['officialUrl'], PHP_URL_HOST);
?>

<div class="guide-head">
  <div class="wrap">
    <p class="crumb">
      <a href="index.php">Home</a> &nbsp;/&nbsp;
      <a href="category.php?id=<?= (int)$doc['categoryId'] ?>"><?= htmlspecialchars($doc['categoryName']) ?></a> &nbsp;/&nbsp;
      <?= htmlspecialchars($doc['documentName']) ?>
    </p>
    <div class="guide-meta">
      <span class="tag"><?= htmlspecialchars($doc['categoryName']) ?></span>
      <span class="date">Last checked: <?= htmlspecialchars($doc['lastReviewedDate']) ?></span>
    </div>
    <h1><?= htmlspecialchars($doc['documentName']) ?></h1>
    <p class="muted" style="max-width:720px; font-size:16px;"><?= htmlspecialchars($doc['description']) ?></p>
  </div>
</div>


<div class="wrap no-print" style="margin-bottom:6px;">
  <div class="check-tools" style="margin-top:0;">
    <a class="btn" href="eligibility.php?id=<?= (int)$doc['documentId'] ?>">Check Eligibility</a>
    <a class="btn btn-ghost" href="checklist.php?id=<?= (int)$doc['documentId'] ?>">Open Checklist</a>
    <?php if ($cu): ?>
      <form method="post" style="display:inline;">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="fav_toggle" value="1">
        <button class="btn btn-ghost" type="submit">
          <?= $faved ? 'Saved - Remove' : 'Save to Favourites' ?>
        </button>
      </form>
    <?php else: ?>
      <a class="btn btn-ghost" href="login.php" title="Login to save favourites">Login to Save</a>
    <?php endif; ?>
    <?php if (isset($_SESSION['flash'])): ?>
      <span class="alert alert-ok" style="margin:0; padding:8px 14px; font-size:14px;">
        <?= htmlspecialchars($_SESSION['flash']) ?>
      </span>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
  </div>
</div>

<div class="wrap">

  <div class="panel">
    <h2>Who can apply?</h2>
    <p><?= htmlspecialchars($doc['eligibility']) ?></p>
  </div>

  <div class="panel">
    <h2>Documents you need</h2>
    <ul class="facts">
      <?php if (empty($proofs)): ?>
        <li><span class="v muted">Check the official portal for the current list of documents.</span></li>
      <?php endif; ?>
      <?php foreach ($proofs as $p): ?>
        <li>
          <span class="k"><?= htmlspecialchars($p['proofType']) ?></span>
          <span class="v"><?= htmlspecialchars($p['requirementDescription']) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="panel">
    <h2>How to apply &mdash; step by step</h2>
    <?php if (empty($steps)): ?>
      <p class="muted">Follow the official portal guide for this service.</p>
    <?php else: ?>
      <ol class="steps">
        <?php foreach ($steps as $s): ?>
          <li><?= htmlspecialchars($s['instruction']) ?></li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </div>

  <?php if ($faqs): ?>
  <div class="panel">
    <h2>Common questions</h2>
    <?php foreach ($faqs as $f): ?>
      <details class="faq">
        <summary><?= htmlspecialchars($f['question']) ?></summary>
        <p><?= htmlspecialchars($f['answer']) ?></p>
      </details>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="panel official">
    <div class="check">&#10003;</div>
    <h2 style="border:0; padding:0; justify-content:center;">Apply on the official website</h2>
    <p class="muted" style="margin-bottom:22px; max-width:560px; margin-left:auto; margin-right:auto; font-size:15.5px;">
      This is the only safe place to apply. DocuGuide never asks for your documents, OTP or payment.
    </p>
    <a class="btn" href="<?= htmlspecialchars($doc['officialUrl']) ?>"
       target="_blank" rel="noopener">
      Open <?= htmlspecialchars($host) ?> &#8599;
    </a>

    <p class="source">
      Source: <?= htmlspecialchars($doc['sourceUrl']) ?><br>
      Last checked: <?= htmlspecialchars($doc['lastReviewedDate']) ?> &middot;
      Fees and rules may change &mdash; verify on the official portal.
    </p>
  </div>

  <p style="margin: 16px 0 36px;">
    <a class="btn btn-ghost" href="index.php">&larr; Back to home</a>
  </p>

</div>

<?php require 'includes/footer.php'; ?>
