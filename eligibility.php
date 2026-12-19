<?php
// Module 4: Eligibility Checker &mdash; answer questions, get a clear Yes / Not yet
require 'config/db.php';
require 'config/auth.php';

$docs = $pdo->query(
    "SELECT d.documentId, d.documentName, c.categoryName
     FROM DOCUMENT d JOIN CATEGORY c ON d.categoryId = c.categoryId
     ORDER BY d.documentName"
)->fetchAll();

$selectedId = (int)($_GET['id'] ?? 0);
$questions = [];
$doc = null;

if ($selectedId) {
    $stmt = $pdo->prepare(
        "SELECT d.documentId, d.documentName, d.eligibility, c.categoryName
         FROM DOCUMENT d JOIN CATEGORY c ON d.categoryId = c.categoryId
         WHERE d.documentId = ?"
    );
    $stmt->execute([$selectedId]);
    $doc = $stmt->fetch();

    if ($doc) {
        $stmt = $pdo->prepare(
            "SELECT question, noteIfNo FROM ELIGIBILITY_QUESTION
             WHERE documentId = ? ORDER BY sortOrder, questionId"
        );
        $stmt->execute([$selectedId]);
        $questions = $stmt->fetchAll();
    }
}

// Handle result (POST)
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $doc) {
    $answers = $_POST['ans'] ?? [];
    $allYes = true;
    $failedNote = '';
    foreach ($questions as $i => $q) {
        if (($answers[$i] ?? '') !== 'yes') {
            $allYes = false;
            $failedNote = $q['noteIfNo'] ?? 'Please check the requirement and try again.';
            break;
        }
    }
    $result = $allYes ? 'yes' : 'no';
    if (!$allYes) {
        $_SESSION['elig_note'] = $failedNote;
    }
}

$page_title = 'Eligibility Checker';
require 'includes/header.php';
?>

<div class="guide-head">
  <div class="wrap">
    <p class="crumb"><a href="index.php">Home</a> &nbsp;/&nbsp; Eligibility Checker</p>
    <div class="guide-meta">
      <span class="tag">Module 4</span>
      <span class="date">Check who can apply</span>
    </div>
    <h1>Eligibility Checker</h1>
    <p class="muted" style="max-width:700px; font-size:16px;">
      Pick a document, answer a few simple questions, and know in 30 seconds
      whether you can apply right now &mdash; or what to do first.
    </p>
  </div>
</div>

<section style="padding-top:30px;">
  <div class="wrap">

    <?php if (isset($_SESSION['flash'])): ?>
      <div class="alert alert-ok"><?= htmlspecialchars($_SESSION['flash']) ?></div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- STEP 1: choose a document -->
    <?php if (!$doc): ?>
      <div class="sec-title">
        <h2>Step 1 &mdash; Choose a document</h2>
      </div>
      <div class="module-strip" style="grid-template-columns: repeat(auto-fill, minmax(240px,1fr));">
        <?php foreach ($docs as $d): ?>
          <a class="module-card" href="eligibility.php?id=<?= (int)$d['documentId'] ?>">
            <span class="mi">&#10003;</span>
            <h3><?= htmlspecialchars($d['documentName']) ?></h3>
            <p><?= htmlspecialchars($d['categoryName']) ?></p>
            <span class="go">Check eligibility &rarr;</span>
          </a>
        <?php endforeach; ?>
      </div>

    <!-- STEP 2: answer questions -->
    <?php else: ?>
      <div class="sec-title">
        <h2>Step 2 &mdash; Answer for &ldquo;<?= htmlspecialchars($doc['documentName']) ?>&rdquo;</h2>
        <p>All answers stay in your browser. Nothing is sent anywhere.</p>
      </div>

      <?php if (empty($questions)): ?>
        <div class="alert alert-info">
          We don&rsquo;t have a question list for this document yet.
          Please read <a href="document.php?id=<?= (int)$doc['documentId'] ?>">the full guide</a> &mdash;
          the &ldquo;Who can apply?&rdquo; section has the official criteria.
        </div>
        <a class="btn btn-ghost" href="eligibility.php">&larr; Choose another document</a>

      <?php else: ?>
        <form class="quiz" method="post" action="eligibility.php?id=<?= (int)$doc['documentId'] ?>">
          <?php foreach ($questions as $i => $q): ?>
            <div class="q">
              <p><?= (int)$i + 1 ?>. <?= htmlspecialchars($q['question']) ?></p>
              <div class="opts">
                <label><input type="radio" name="ans[<?= (int)$i ?>]" value="yes" required> <span>Yes, I can</span></label>
                <label><input type="radio" name="ans[<?= (int)$i ?>]" value="no"> <span>No, not yet</span></label>
              </div>
            </div>
          <?php endforeach; ?>

          <div class="check-tools no-print">
            <button type="submit" class="btn">Check my eligibility</button>
            <a class="btn btn-ghost" href="eligibility.php">&larr; Change document</a>
          </div>
        </form>

        <!-- STEP 3: result -->
        <?php if ($result === 'yes'): ?>
          <div class="result-card yes">
            <svg width="52" height="52" viewBox="0 0 52 52" fill="none"><circle cx="26" cy="26" r="24" stroke="#1a7f37" stroke-width="3"/><path d="M15 27l7 7 15-16" stroke="#1a7f37" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <div class="big">You are eligible to apply</div>
            <p>Based on your answers, you meet the basic criteria for
               <b><?= htmlspecialchars($doc['documentName']) ?></b>.</p>
            <div class="check-tools" style="justify-content:center; margin-top:20px; margin-bottom:0;">
              <a class="btn" href="document.php?id=<?= (int)$doc['documentId'] ?>">See full application guide</a>
              <a class="btn btn-ghost" href="checklist.php?id=<?= (int)$doc['documentId'] ?>">Open checklist</a>
            </div>
          </div>
        <?php elseif ($result === 'no'): ?>
          <div class="result-card no">
            <svg width="52" height="52" viewBox="0 0 52 52" fill="none"><circle cx="26" cy="26" r="24" stroke="#e8710a" stroke-width="3"/><path d="M26 14v13l9 5" stroke="#e8710a" stroke-width="3.5" stroke-linecap="round"/></svg>
            <div class="big">Not yet &mdash; you have something to do first</div>
            <p><?= htmlspecialchars($_SESSION['elig_note'] ?? 'Please complete the missing requirement before applying.') ?></p>
            <div class="check-tools" style="justify-content:center; margin-top:20px; margin-bottom:0;">
              <a class="btn" href="document.php?id=<?= (int)$doc['documentId'] ?>">Read the full guide</a>
              <a class="btn btn-ghost" href="eligibility.php?id=<?= (int)$doc['documentId'] ?>">Try again</a>
            </div>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    <?php endif; ?>

  </div>
</section>

<?php require 'includes/footer.php'; ?>
