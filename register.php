<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Register';
$errors = [];
$success = '';

$fullName = '';
$email = '';
$phone = '';
$address = '';
$role = 'member';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $role = $_POST['role'] ?? 'member';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (!in_array($role, ['member', 'librarian'], true)) {
        $errors[] = 'Select a valid account type.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO users (role, full_name, email, password_hash, phone, address)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                $role,
                $fullName,
                $email,
                $passwordHash,
                $phone !== '' ? $phone : null,
                $address !== '' ? $address : null
            ]);

            $success = 'Account created successfully. You can now login.';
            $fullName = $email = $phone = $address = '';
            $role = 'member';
        }
    }
}

require_once __DIR__ . '/layout/header.php';
?>

<h1 class="mb-4">Register</h1>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<form method="post" class="col-md-6">
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control"
               value="<?= htmlspecialchars($fullName) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= htmlspecialchars($email) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control"
               value="<?= htmlspecialchars($phone) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"><?= htmlspecialchars($address) ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Account Type</label>
        <select name="role" class="form-select">
            <option value="member" <?= $role === 'member' ? 'selected' : '' ?>>Member</option>
            <option value="librarian" <?= $role === 'librarian' ? 'selected' : '' ?>>Librarian</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-dark">Register</button>
</form>

<?php require_once __DIR__ . '/layout/footer.php'; ?>