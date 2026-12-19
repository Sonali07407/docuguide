<?php
// Module 7: User Account &mdash; profile + favourite guides (save / remove)
require 'config/db.php';
require 'config/auth.php';
require_login('login.php');

$user = current_user();

// toggle favourite
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $_SESSION['flash'] = 'Session expired &mdash; please try again.';
        header('Location: account.php');
        exit;
    }
    $docId = (int)($_POST['doc_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($docId > 0 && $action === 'remove') {
        $stmt = $pdo->prepare("DELETE FROM FAVOURITE WHERE userId = ? AND documentId = ?");
        $stmt->execute([$user['id'], $docId]);
        $_SESSION['flash'] = 'Removed from your favourites.';
    } elseif ($docId > 0 && $action === 'add') {
        $stmt = $pdo->prepare(
            "INSERT IGNORE INTO FAVOURITE (userId, documentId, savedDate) VALUES (?, ?, CURDATE())"
        );
        $stmt->execute([$user['id'], $docId]);
        $_SESSION['flash'] = 'Saved to your favourites!';
    } elseif ($action === 'logout') {
        session_destroy();
        header('Location: index.php');
        exit;
    }
    header('Location: account.php');
    exit;
}

// my favourites
$stmt = $pdo->prepare(
    "SELECT d.documentId, d.documentName, d.description, c.categoryName, f.savedDate
     FROM FAVOURITE f
     JOIN DOCUMENT d ON f.documentId = d.documentId
     JOIN CATEGORY c ON d.categoryId = c.categoryId
     WHERE f.userId = ? ORDER BY f.savedDate DESC, d.documentName"
);
$stmt->execute([$user['id']]);
$favs = $stmt->fetchAll();

// all docs (to add new favourites)
$allDocs = $pdo->query(
    "SELECT documentId, documentName FROM DOCUMENT ORDER BY documentName"
)->fetchAll();

$page_title = 'My Account';
require 'includes/header.php';
?>

<div class="guide-head">
  <div class="wrap">
    <p class="crumb"><a href="index.php">Home</a> &nbsp;/&nbsp; My Account</p>
    <div class="guide-meta">
      <span class="tag">Module 7 &middot; User Account</span>
      <span class="date"><?= htmlspecialchars($user['email']) ?></span>
    </div>
    <h1>Hello, <?= htmlspecialchars($user['name']) ?></h1>
    <p class="muted" style="font-size:16px;">Your saved favourite guides live here.</p>
  </div>
</div>

<section style="padding-top:30px;">
  <div class="wrap">

    <?php if (isset($_SESSION['flash'])): ?>
      <div class="alert alert-ok"><?= htmlspecialchars($_SESSION['flash']) ?></div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <div class="check-tools no-print">
      <a class="btn btn-ghost" href="index.php#guides">+ Find more guides</a>
      <form method="post" style="display:inline;">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="action" value="logout">
        <button class="btn-sm danger" type="submit">Logout</button>
      </form>
    </div>

    <div class="sec-title" style="text-align:left; margin-bottom:20px;">
      <h2 style="font-size:22px;">Favourite guides (<?= count($favs) ?>)</h2>
    </div>

    <?php if (empty($favs)): ?>
      <div class="alert alert-info">
        No favourites yet. Open any guide and click <b>&ldquo;Save to favourites&rdquo;</b>,
        or add one below.
      </div>
    <?php else: ?>
      <?php foreach ($favs as $f): ?>
        <div class="fav-row">
          <div>
            <a href="document.php?id=<?= (int)$f['documentId'] ?>"><?= htmlspecialchars($f['documentName']) ?></a>
            <div class="meta"><?= htmlspecialchars($f['categoryName']) ?> &middot; saved <?= htmlspecialchars($f['savedDate']) ?></div>
          </div>
          <div style="display:flex; gap:8px;">
            <a class="btn-sm" href="document.php?id=<?= (int)$f['documentId'] ?>">Open</a>
            <form method="post" style="display:inline;">
              <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="doc_id" value="<?= (int)$f['documentId'] ?>">
              <button class="btn-sm danger" type="submit">Remove</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="panel" style="margin-top:30px;">
      <h2>Add a guide to favourites</h2>
      <form method="post" style="display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="action" value="add">
        <div class="field" style="flex:1; min-width:240px; margin:0;">
          <label for="doc">Document</label>
          <select id="doc" name="doc_id" required>
            <option value="">Choose a document&hellip;</option>
            <?php foreach ($allDocs as $d): ?>
              <option value="<?= (int)$d['documentId'] ?>"><?= htmlspecialchars($d['documentName']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button class="btn" type="submit">Save</button>
      </form>
    </div>

    <div class="panel" style="margin-top:20px;">
      <h2>Your details</h2>
      <ul class="facts">
        <li><span class="k">Name</span><span class="v"><?= htmlspecialchars($user['name']) ?></span></li>
        <li><span class="k">Email</span><span class="v"><?= htmlspecialchars($user['email']) ?></span></li>
        <li><span class="k">User ID</span><span class="v">#<?= (int)$user['id'] ?></span></li>
      </ul>
    </div>

  </div>
</section>

<?php require 'includes/footer.php'; ?>
