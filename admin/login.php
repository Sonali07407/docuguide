<?php
// Module 9: Admin Panel &mdash; admin login
require '../config/db.php';
require '../config/auth.php';

if (is_admin()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Session expired. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM ADMIN WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($pass, $admin['passwordHash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'      => (int)$admin['adminId'],
                'name'    => $admin['username'],
                'email'   => '',
                'isAdmin' => true,
            ];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Wrong username or password.';
    }
}

$page_title = 'Admin Login';
require '../includes/header.php';
?>

<section>
  <div class="wrap">
    <div class="form-card">
      <h1>Admin Panel</h1>
      <p class="sub">Authorized administrators only.</p>

      <?php if ($error): ?>
        <div class="alert alert-err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="field">
          <label for="username">Username</label>
          <input id="username" type="text" name="username" required autocomplete="username">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-block">Login as Admin</button>
      </form>

      <div class="alert alert-info" style="margin-top:22px; font-size:13.5px;">
        <b>Demo admin:</b> admin / docuguide2026
      </div>
    </div>
  </div>
</section>

<?php require '../includes/footer.php'; ?>
