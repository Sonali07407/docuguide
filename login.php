<?php
// Module 7: User Account &mdash; login
require 'config/db.php';
require 'config/auth.php';

if (current_user() && !is_admin()) {
    header('Location: account.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Session expired. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM USER WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass, $user['passwordHash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'      => (int)$user['userId'],
                'name'    => $user['name'],
                'email'   => $user['email'],
                'isAdmin' => false,
            ];
            $_SESSION['flash'] = 'Welcome back, ' . $user['name'] . '!';
            header('Location: account.php');
            exit;
        }
        $error = 'Wrong email or password.';
    }
}

$page_title = 'Login';
require 'includes/header.php';
?>

<section>
  <div class="wrap">
    <div class="form-card">
      <h1>Login</h1>
      <p class="sub">Sign in to save favourite guides and send feedback.</p>

      <?php if ($error): ?>
        <div class="alert alert-err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-ok"><?= htmlspecialchars($_SESSION['flash']) ?></div>
        <?php unset($_SESSION['flash']); ?>
      <?php endif; ?>

      <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="field">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="demo@docuguide.local">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
        </div>
        <button type="submit" class="btn btn-block">Login</button>
      </form>

      <p class="form-alt">New here? <a href="register.php" style="color:var(--blue);">Create an account</a></p>

      <div class="alert alert-info" style="margin-top:22px; font-size:13.5px;">
        <b>Demo login:</b> demo@docuguide.local / demo123
      </div>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
