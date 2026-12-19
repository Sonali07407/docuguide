<?php
// Admin: manage categories
$adminTitle = 'Categories';
require __DIR__ . '/_layout_start.php';

$msg = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // move documents to category 1 or prevent delete if has docs
    $cnt = $pdo->prepare("SELECT COUNT(*) FROM DOCUMENT WHERE categoryId = ?");
    $cnt->execute([$id]);
    if ($cnt->fetchColumn() > 0) {
        $msg = 'Cannot delete: documents still use this category.';
    } else {
        $pdo->prepare("DELETE FROM CATEGORY WHERE categoryId = ?")->execute([$id]);
        $msg = 'Category deleted.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $msg = 'Session expired &mdash; try again.';
    } else {
        $name = trim($_POST['categoryName'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($name === '') {
            $msg = 'Category name is required.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO CATEGORY (categoryName, description, adminId) VALUES (?,?,?)"
                );
                $stmt->execute([$name, $desc, $_SESSION['user']['id']]);
                $msg = 'Category added.';
            } catch (PDOException $e) {
                $msg = 'Category already exists.';
            }
        }
    }
}

$cats = $pdo->query(
    "SELECT c.*, COUNT(d.documentId) AS docs
     FROM CATEGORY c LEFT JOIN DOCUMENT d ON c.categoryId = d.categoryId
     GROUP BY c.categoryId ORDER BY c.categoryId"
)->fetchAll();
?>

<h1>Categories</h1>
<p class="sub">Six clear groups of documents (Module 3 &middot; Categories).</p>

<?php if ($msg): ?>
  <div class="alert <?= str_starts_with($msg, 'Cannot') || str_starts_with($msg, 'Category already') ? 'alert-err' : 'alert-ok' ?>">
    <?= htmlspecialchars($msg) ?>
  </div>
<?php endif; ?>

<div class="admin-form" style="margin-bottom:28px;">
  <h2 style="font-size:19px; color:var(--navy); margin-bottom:18px;">Add category</h2>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="add" value="1">
    <div class="row2">
      <div class="field">
        <label>Category name *</label>
        <input type="text" name="categoryName" required placeholder="e.g. Transport Documents">
      </div>
      <div class="field">
        <label>Description</label>
        <input type="text" name="description" placeholder="Short line shown on the card">
      </div>
    </div>
    <button class="btn" type="submit">Add category</button>
  </form>
</div>

<div class="tbl-wrap">
  <table class="tbl">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Description</th><th>Documents</th><th style="width:120px;">Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($cats as $c): ?>
        <tr>
          <td>#<?= (int)$c['categoryId'] ?></td>
          <td><b><?= htmlspecialchars($c['categoryName']) ?></b></td>
          <td><?= htmlspecialchars($c['description']) ?></td>
          <td><?= (int)$c['docs'] ?></td>
          <td>
            <a class="btn-sm danger" href="categories.php?delete=<?= (int)$c['categoryId'] ?>"
               onclick="return confirm('Delete this category?');">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/_layout_end.php'; ?>
