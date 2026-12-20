<?php
$pageTitle = 'Login';
require __DIR__ . '/config/config.php';
require __DIR__ . '/auth/session.php';
require __DIR__ . '/auth/csrf.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        header('Location: ' . ($user['role'] === 'librarian'
            ? '/G1-library_management/admin/dashboard.php'
            : '/G1-library_management/index.php'));
        exit;
    }
    $error = 'Invalid email or password.';
}
require __DIR__ . '/layout/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5">
<div class="card"><div class="card-body">
<h2 class="card-title mb-3">Login</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" novalidate>
<?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Email</label>
  <input class="form-control" type="email" name="email" required></div>
  <div class="mb-3"><label class="form-label">Password</label>
  <input class="form-control" type="password" name="password" required></div>
  <button class="btn btn-primary w-100" type="submit">Login</button>
</form>
<p class="mt-3 mb-0">No account? <a href="register.php">Register</a></p>
</div></div>
</div></div>
<?php require __DIR__ . '/layout/footer.php'; ?>
