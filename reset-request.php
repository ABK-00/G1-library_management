<?php
$pageTitle = 'Generate password reset link';
require __DIR__ . '/config/config.php';
require __DIR__ . '/auth/session.php';
require __DIR__ . '/auth/csrf.php';
require_role('librarian');

$link = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user) {
        $error = 'No account with that email.';
    } else {
        $pdo->prepare("DELETE FROM password_resets WHERE user_id = ?")->execute([$user['id']]);
        $token = bin2hex(random_bytes(32));
        $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$user['id'], hash('sha256', $token), date('Y-m-d H:i:s', time() + 3600)]);
        $link = '/G1-library_management/reset.php?token=' . $token;
    }
}
require __DIR__ . '/layout/header.php';
?>
<h1 class="mb-3">Generate password reset link</h1>
<p class="text-muted">Librarian only. No email is sent (spike #9: email deferred) — copy the link and give it to the member.</p>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($link): ?><div class="alert alert-success">Reset link (valid 1 hour):<br><a href="<?= htmlspecialchars($link) ?>"><?= htmlspecialchars($link) ?></a></div><?php endif; ?>
<form method="post" class="row g-2"><div class="col-md-6">
<?= csrf_field() ?>
<input class="form-control" type="email" name="email" placeholder="Member email" required>
</div><div class="col-md-3"><button class="btn btn-primary" type="submit">Generate link</button></div></form>
<?php require __DIR__ . '/layout/footer.php'; ?>
