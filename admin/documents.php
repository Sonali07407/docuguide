<?php
// Admin: manage documents &mdash; list, add, edit, delete
$adminTitle = 'Documents';
require __DIR__ . '/_layout_start.php';

$msg = '';
$categories = $pdo->query("SELECT categoryId, categoryName FROM CATEGORY ORDER BY categoryId")->fetchAll();

// ---- DELETE ----
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM DOCUMENT WHERE documentId = ?");
    $stmt->execute([$id]);
    $msg = "Document #$id deleted.";
}

// ---- ADD / EDIT ----
$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
if ($editId) {
    $stmt = $pdo->prepare("SELECT * FROM DOCUMENT WHERE documentId = ?");
    $stmt->execute([$editId]);
    $edit = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $msg = 'Session expired &mdash; try again.';
    } else {
        $data = [
            'name'     => trim($_POST['documentName'] ?? ''),
            'desc'     => trim($_POST['description'] ?? ''),
            'elig'     => trim($_POST['eligibility'] ?? ''),
            'url'      => trim($_POST['officialUrl'] ?? ''),
            'src'      => trim($_POST['sourceUrl'] ?? ''),
            'reviewed' => $_POST['lastReviewedDate'] ?? date('Y-m-d'),
            'cat'      => (int)($_POST['categoryId'] ?? 1),
        ];
        if ($data['name'] === '') {
            $msg = 'Document name is required.';
        } elseif ($editId) {
            $stmt = $pdo->prepare(
                "UPDATE DOCUMENT SET documentName=?, description=?, eligibility=?,
                 officialUrl=?, sourceUrl=?, lastReviewedDate=?, categoryId=?, adminId=?
                 WHERE documentId=?"
            );
            $stmt->execute([$data['name'],$data['desc'],$data['elig'],$data['url'],
                            $data['src'],$data['reviewed'],$data['cat'],
                            $_SESSION['user']['id'], $editId]);
            $msg = "Document updated.";
            $editId = 0; $edit = null;
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO DOCUMENT (documentName, description, eligibility,
                 officialUrl, sourceUrl, lastReviewedDate, categoryId, adminId)
                 VALUES (?,?,?,?,?,?,?,?)"
            );
            $stmt->execute([$data['name'],$data['desc'],$data['elig'],$data['url'],
                            $data['src'],$data['reviewed'],$data['cat'],
                            $_SESSION['user']['id']]);
            $msg = "Document added (ID " . $pdo->lastInsertId() . ").";
        }
    }
}

$docs = $pdo->query(
    "SELECT d.*, c.categoryName FROM DOCUMENT d
     JOIN CATEGORY c ON d.categoryId = c.categoryId
     ORDER BY d.documentName"
)->fetchAll();
?>

<h1>Documents</h1>
<p class="sub">Add, edit or remove document guides (Module 9 &middot; Admin Panel).</p>

<?php if ($msg): ?>
  <div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- ADD / EDIT FORM -->
<div class="admin-form" style="margin-bottom:28px;">
  <h2 style="font-size:19px; color:var(--navy); margin-bottom:18px;">
    <?= $edit ? 'Edit document #' . $editId : 'Add new document' ?>
  </h2>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="save" value="1">
    <div class="row2">
      <div class="field">
        <label>Document name *</label>
        <input type="text" name="documentName" required
               value="<?= htmlspecialchars($edit['documentName'] ?? '') ?>"
               placeholder="e.g. Ration Card">
      </div>
      <div class="field">
        <label>Category</label>
        <select name="categoryId">
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['categoryId'] ?>"
              <?= (int)($edit['categoryId'] ?? 1) === (int)$c['categoryId'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['categoryName']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="field">
      <label>Description</label>
      <input type="text" name="description"
             value="<?= htmlspecialchars($edit['description'] ?? '') ?>"
             placeholder="One-line summary shown on cards">
    </div>
    <div class="field">
      <label>Who can apply (eligibility)</label>
      <textarea name="eligibility" rows="3"
                placeholder="Who is allowed to apply"><?= htmlspecialchars($edit['eligibility'] ?? '') ?></textarea>
    </div>
    <div class="row2">
      <div class="field">
        <label>Official URL</label>
        <input type="url" name="officialUrl"
               value="<?= htmlspecialchars($edit['officialUrl'] ?? '') ?>"
               placeholder="https://...">
      </div>
      <div class="field">
        <label>Source URL</label>
        <input type="url" name="sourceUrl"
               value="<?= htmlspecialchars($edit['sourceUrl'] ?? '') ?>"
               placeholder="https://...">
      </div>
    </div>
    <div class="row2">
      <div class="field">
        <label>Last reviewed date</label>
        <input type="date" name="lastReviewedDate"
               value="<?= htmlspecialchars($edit['lastReviewedDate'] ?? date('Y-m-d')) ?>">
      </div>
      <div class="field" style="display:flex; align-items:flex-end; gap:10px;">
        <button class="btn" type="submit"><?= $edit ? 'Update document' : 'Add document' ?></button>
        <?php if ($edit): ?>
          <a class="btn btn-ghost" href="documents.php">Cancel</a>
        <?php endif; ?>
      </div>
    </div>
  </form>
</div>

<!-- LIST -->
<div class="tbl-wrap">
  <table class="tbl">
    <thead>
      <tr>
        <th>ID</th><th>Name</th><th>Category</th><th>Last reviewed</th>
        <th>Official link</th><th style="width:170px;">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($docs as $d): ?>
        <tr>
          <td>#<?= (int)$d['documentId'] ?></td>
          <td><b><?= htmlspecialchars($d['documentName']) ?></b></td>
          <td><?= htmlspecialchars($d['categoryName']) ?></td>
          <td><?= htmlspecialchars($d['lastReviewedDate']) ?></td>
          <td>
            <?php if ($d['officialUrl']): ?>
              <a href="<?= htmlspecialchars($d['officialUrl']) ?>" target="_blank" rel="noopener">open &#8599;</a>
            <?php else: ?>&mdash;<?php endif; ?>
          </td>
          <td>
            <a class="btn-sm" href="documents.php?edit=<?= (int)$d['documentId'] ?>">Edit</a>
            <a class="btn-sm danger" href="documents.php?delete=<?= (int)$d['documentId'] ?>"
               onclick="return confirm('Delete <?= htmlspecialchars(addslashes($d['documentName'])) ?>? All steps/proofs/FAQs will be removed too.');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/_layout_end.php'; ?>
