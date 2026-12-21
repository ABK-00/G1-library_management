<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/auth/session.php';
require_once __DIR__ . '/auth/csrf.php';
require_role('member');

$userId = (int) $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (strlen($phone) > 30) {
        $error = 'Phone must be 30 characters or less.';
    } elseif (strlen($address) > 255) {
        $error = 'Address must be 255 characters or less.';
    } else {
        $stmt = $pdo->prepare('UPDATE users SET phone = ?, address = ? WHERE id = ?');
        $stmt->execute([$phone ?: null, $address ?: null, $userId]);
        $success = 'Profile saved.';
    }
}

$stmt = $pdo->prepare('SELECT full_name, email, phone, address FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

$pageTitle = 'My Profile';
require_once __DIR__ . '/layout/header.php';
?>
<h1 class="h3 mb-3">My Profile</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="post" class="card p-3">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="name">Name</label>
        <input class="form-control" id="name" value="<?= htmlspecialchars($user['full_name']) ?>" readonly>
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" id="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
    </div>
    <div class="mb-3">
        <label class="form-label" for="phone">Phone</label>
        <input class="form-control" id="phone" name="phone" maxlength="30"
               value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="address">Address</label>
        <textarea class="form-control" id="address" name="address" maxlength="255"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
    </div>
    <button class="btn btn-primary" type="submit">Save profile</button>
</form>
<?php require_once __DIR__ . '/layout/footer.php'; ?>