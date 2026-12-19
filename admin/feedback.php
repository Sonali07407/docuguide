<?php
// Admin: review feedback &mdash; mark New &rarr; Reviewed
$adminTitle = 'Feedback';
require __DIR__ . '/_layout_start.php';

$msg = '';

if (isset($_GET['review'])) {
    $id = (int)$_GET['review'];
    $pdo->prepare("UPDATE FEEDBACK SET status='Reviewed', adminId=? WHERE feedbackId=?")
        ->execute([$_SESSION['user']['id'], $id]);
    $msg = "Feedback #$id marked as reviewed.";
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM FEEDBACK WHERE feedbackId=?")->execute([$id]);
    $msg = "Feedback #$id deleted.";
}

$all = $pdo->query(
    "SELECT f.*, u.name, u.email
     FROM FEEDBACK f LEFT JOIN USER u ON f.userId = u.userId
     ORDER BY FIELD(f.status,'New','Reviewed'), f.submissionDate DESC, f.feedbackId DESC"
)->fetchAll();
?>

<h1>Feedback</h1>
<p class="sub">Review messages from users &mdash; &ldquo;information is old&rdquo; reports (Module 8 &middot; Admin side).</p>

<?php if ($msg): ?>
  <div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="tbl-wrap">
  <table class="tbl">
    <thead>
      <tr>
        <th>ID</th><th>Message</th><th>From</th><th>Date</th><th>Status</th><th style="width:190px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($all)): ?>
        <tr><td colspan="6" class="muted">No feedback yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($all as $f): ?>
        <tr>
          <td>#<?= (int)$f['feedbackId'] ?></td>
          <td style="max-width:380px;"><?= htmlspecialchars($f['message']) ?></td>
          <td>
            <?= htmlspecialchars($f['name'] ?: 'Anonymous') ?><br>
            <span class="muted" style="font-size:12.5px;"><?= htmlspecialchars($f['email'] ?: '') ?></span>
          </td>
          <td><?= htmlspecialchars($f['submissionDate']) ?></td>
          <td>
            <span class="badge <?= $f['status'] === 'Reviewed' ? 'reviewed' : 'new' ?>">
              <?= htmlspecialchars($f['status']) ?>
            </span>
          </td>
          <td>
            <?php if ($f['status'] === 'New'): ?>
              <a class="btn-sm primary" href="feedback.php?review=<?= (int)$f['feedbackId'] ?>">Mark reviewed</a>
            <?php endif; ?>
            <a class="btn-sm danger" href="feedback.php?delete=<?= (int)$f['feedbackId'] ?>"
               onclick="return confirm('Delete this feedback?');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/_layout_end.php'; ?>
