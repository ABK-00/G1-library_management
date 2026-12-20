<?php
$pageTitle = 'Reset password';
require __DIR__ . '/config/config.php';
require __DIR__ . '/auth/session.php';
require __DIR__ . '/auth/csrf.php';

$token = $_GET['token'] ?? '';
$error = ''; $done = false; $valid = false; $resetId = null;
if ($token !== '') {
    $stmt = $pdo->prepare("SELECT id, user_id FROM password_resets WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()");
    $stmt->execute([hash('sha256', $token)]);
    $row = $stmt->fetch();
    if ($row) { $valid = true; $resetId = (int)$row['id']; $userId = (int)$row['user_id']; }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid) {
verify_csrf();
    $new = $_POST['password'] ?? ''; $confirm = $_POST['confirm'] ?? '';
    if (strlen($new) < 8) { $error = 'Password must be at least 8 characters.'; }
    elseif ($new !== $confirm) { $error = 'Passwords do not match.'; }
    else {
        $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
            ->execute([password_hash($new, PASSWORD_DEFAULT), $userId]);
        $pdo->prepare("UPDATE password_resets SET used_at = NOW() WHERE id = ?")->execute([$resetId]);
        $done = true;
    }
}
require __DIR__ . '/layout/header.php';
?>
<h1 class="mb-3">Reset password</h1>
<?php if ($done): ?>
  <div class="alert alert-success">Password updated. <a href="login.php">Login</a></div>
<?php elseif (!$valid): ?>
  <div class="alert alert-danger">This reset link is invalid, expired, or already used.</div>
<?php else: ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" class="col-md-5" novalidate>
<?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">New password</label>
    <input class="form-control" type="password" name="password" required></div>
    <div class="mb-3"><label class="form-label">Confirm password</label>
    <input class="form-control" type="password" name="confirm" required></div>
    <button class="btn btn-primary" type="submit">Set password</button>
  </form>
<?php endif; ?>
<?php require __DIR__ . '/layout/footer.php'; ?>
