<?php
// Module 7: User Account &mdash; register
require 'config/db.php';
require 'config/auth.php';

if (current_user()) {
    header('Location: account.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Session expired. Please try again.';
    } else {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $pass2 = $_POST['password2'] ?? '';

        if ($name === '' || $email === '' || $pass === '') {
            $error = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email.';
        } elseif (strlen($pass) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif ($pass !== $pass2) {
            $error = 'Passwords do not match.';
        } else {
            $stmt = $pdo->prepare("SELECT userId FROM USER WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'An account with this email already exists.';
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO USER (name, email, passwordHash) VALUES (?, ?, ?)"
                );
                $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);

                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'      => (int)$pdo->lastInsertId(),
                    'name'    => $name,
                    'email'   => $email,
                    'isAdmin' => false,
                ];
                $_SESSION['flash'] = 'Account created. Welcome, ' . $name . '!';
                header('Location: account.php');
                exit;
            }
        }
    }
}

$page_title = 'Register';
require 'includes/header.php';
?>

<section>
  <div class="wrap">
    <div class="form-card">
      <h1>Create account</h1>
      <p class="sub">Save your favourite guides and send feedback.</p>

      <?php if ($error): ?>
        <div class="alert alert-err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="field">
          <label for="name">Full name</label>
          <input id="name" type="text" name="name" required
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                 placeholder="Your name">
        </div>
        <div class="field">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="you@example.com">
        </div>
        <div class="field">
          <label for="password">Password (min 6 characters)</label>
          <input id="password" type="password" name="password" required minlength="6">
        </div>
        <div class="field">
          <label for="password2">Confirm password</label>
          <input id="password2" type="password" name="password2" required minlength="6">
        </div>
        <button type="submit" class="btn btn-block">Create account</button>
      </form>

      <p class="form-alt">Already registered? <a href="login.php" style="color:var(--blue);">Login</a></p>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
