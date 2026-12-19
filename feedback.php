<?php
// Module 8: Feedback &mdash; &ldquo;information is old&rdquo; reports, stored in MySQL
require 'config/db.php';
require 'config/auth.php';

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Session expired. Please try again.';
    } else {
        $message = trim($_POST['message'] ?? '');
        $subject = trim($_POST['subject'] ?? 'General');

        if (strlen($message) < 10) {
            $error = 'Please write at least 10 characters so we can understand the issue.';
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO FEEDBACK (message, submissionDate, status, userId)
                 VALUES (?, CURDATE(), 'New', ?)"
            );
            $stmt->execute(
                ['[' . $subject . '] ' . $message, $user['id'] ?? null]
            );
            $_SESSION['flash'] = 'Thank you! Your feedback has been sent to our team.';
            header('Location: feedback.php');
            exit;
        }
    }
}

// my feedback (if logged in)
$myFb = [];
if ($user) {
    $stmt = $pdo->prepare(
        "SELECT message, submissionDate, status FROM FEEDBACK
         WHERE userId = ? ORDER BY submissionDate DESC, feedbackId DESC LIMIT 10"
    );
    $stmt->execute([$user['id']]);
    $myFb = $stmt->fetchAll();
}

// public recent feedback (reviewed only)
$recent = $pdo->query(
    "SELECT f.message, f.submissionDate, f.status, u.name
     FROM FEEDBACK f LEFT JOIN USER u ON f.userId = u.userId
     WHERE f.status = 'Reviewed'
     ORDER BY f.submissionDate DESC LIMIT 5"
)->fetchAll();

$page_title = 'Feedback';
require 'includes/header.php';
?>

<div class="guide-head">
  <div class="wrap">
    <p class="crumb"><a href="index.php">Home</a> &nbsp;/&nbsp; Feedback</p>
    <div class="guide-meta">
      <span class="tag">Module 8 &middot; Feedback</span>
      <span class="date">Tell us if something is old</span>
    </div>
    <h1>Feedback</h1>
    <p class="muted" style="max-width:700px; font-size:16px;">
      Rules and fees change often. If you find information that is outdated,
      tell us &mdash; our admin team reviews every message.
    </p>
  </div>
</div>

<section style="padding-top:30px;">
  <div class="wrap">

    <?php if (isset($_SESSION['flash'])): ?>
      <div class="alert alert-ok"><?= htmlspecialchars($_SESSION['flash']) ?></div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <div class="fb-grid">
      <!-- form -->
      <div class="panel" style="margin:0;">
        <h2>Send feedback</h2>
        <?php if (isset($error)): ?>
          <div class="alert alert-err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!$user): ?>
          <div class="alert alert-info">
            You are not logged in &mdash; feedback still works, but
            <a href="login.php">login</a> so we can reply to you.
          </div>
        <?php endif; ?>

        <form method="post">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <div class="field">
            <label for="subject">What is this about?</label>
            <select id="subject" name="subject">
              <option>General</option>
              <option>Outdated information</option>
              <option>Wrong official link</option>
              <option>Missing document</option>
              <option>Website problem</option>
            </select>
          </div>
          <div class="field">
            <label for="message">Your message</label>
            <textarea id="message" name="message" rows="6" required
                      placeholder="Example: The Aaple Sarkar menu name changed &mdash; please update the steps for Caste Certificate."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn">Send feedback</button>
        </form>
      </div>

      <!-- my + recent -->
      <div>
        <?php if ($myFb): ?>
          <div class="panel" style="margin:0 0 18px;">
            <h2>Your recent feedback</h2>
            <?php foreach ($myFb as $f): ?>
              <div class="fb-item">
                <span class="badge <?= $f['status'] === 'Reviewed' ? 'reviewed' : 'new' ?>">
                  <?= htmlspecialchars($f['status']) ?>
                </span>
                <p style="margin-top:8px; font-size:15px;"><?= htmlspecialchars($f['message']) ?></p>
                <div class="who">Sent: <?= htmlspecialchars($f['submissionDate']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="panel" style="margin:0;">
          <h2>Recently reviewed</h2>
          <?php if (empty($recent)): ?>
            <p class="muted">No public feedback yet.</p>
          <?php endif; ?>
          <?php foreach ($recent as $f): ?>
            <div class="fb-item" style="border-left-color: var(--green);">
              <p style="font-size:15px;"><?= htmlspecialchars($f['message']) ?></p>
              <div class="who">
                <?= htmlspecialchars($f['name'] ?: 'Anonymous') ?> &middot;
                <?= htmlspecialchars($f['submissionDate']) ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>
</section>

<?php require 'includes/footer.php'; ?>
