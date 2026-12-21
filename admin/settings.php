<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../auth/csrf.php';
require_role('librarian');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $loanDays = filter_input(INPUT_POST, 'loan_days', FILTER_VALIDATE_INT);
    $finePerDay = filter_input(INPUT_POST, 'fine_per_day', FILTER_VALIDATE_FLOAT);

    if ($loanDays === false || $loanDays < 1) {
        $error = 'Loan period must be at least 1 day.';
    } elseif ($finePerDay === false || $finePerDay < 0) {
        $error = 'Fine per day cannot be negative.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO library_settings (id, loan_days, fine_per_day) VALUES (1, ?, ?)
             ON DUPLICATE KEY UPDATE loan_days = VALUES(loan_days), fine_per_day = VALUES(fine_per_day)'
        );
        $stmt->execute([$loanDays, $finePerDay]);
        $success = 'Settings saved.';
    }
}

$settings = $pdo->query('SELECT loan_days, fine_per_day FROM library_settings WHERE id = 1')->fetch()
    ?: ['loan_days' => 14, 'fine_per_day' => '0.00'];

$pageTitle = 'Loan Settings';
require_once __DIR__ . '/../layout/header.php';
?>
<h1 class="h3 mb-3">Loan Settings</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="post" class="card p-3">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="loan_days">Loan period (days)</label>
        <input class="form-control" type="number" min="1" step="1" required
               id="loan_days" name="loan_days" value="<?= htmlspecialchars($settings['loan_days']) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="fine_per_day">Fine per day (GH₵)</label>
        <input class="form-control" type="number" min="0" step="0.01" required
               id="fine_per_day" name="fine_per_day" value="<?= htmlspecialchars($settings['fine_per_day']) ?>">
    </div>
    <button class="btn btn-primary" type="submit">Save settings</button>
</form>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>