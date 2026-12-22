<?php
require_once __DIR__ . '/../auth/guard.php';
require_admin();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../auth/csrf.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $loanDays = filter_input(INPUT_POST, 'loan_days', FILTER_VALIDATE_INT);
    $finePerDay = filter_input(INPUT_POST, 'fine_per_day', FILTER_VALIDATE_FLOAT);

    if ($loanDays === false || $loanDays < 1) {
        $errors['loan_days'] = 'Loan period must be at least 1 day.';
    }
    if ($finePerDay === false || $finePerDay < 0) {
        $errors['fine_per_day'] = 'Fine per day cannot be negative.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->execute([(string) $loanDays, 'loan_days']);
        $stmt->execute([(string) $finePerDay, 'fine_per_day']);
        $success = 'Settings saved.';
    }
}

$settings = [];
foreach ($pdo->query("SELECT setting_key, setting_value FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$pageTitle = 'Settings';
require __DIR__ . '/../layout/header.php';
?>
<h1 class="h3 mb-3">Library settings</h1>

<?php if ($success): ?>
  <div class="alert alert-success" role="status"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="post" class="card p-3" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label" for="loan_days">Loan period (days) <span aria-hidden="true">*</span></label>
    <input class="form-control <?= isset($errors['loan_days']) ? 'is-invalid' : '' ?>" type="number" min="1" step="1" required aria-required="true" <?= isset($errors['loan_days']) ? 'aria-invalid="true" aria-describedby="loan_days-error"' : '' ?> id="loan_days" name="loan_days" value="<?= htmlspecialchars($settings['loan_days']) ?>">
    <?php if (isset($errors['loan_days'])): ?>
      <div class="invalid-feedback d-block" id="loan_days-error"><?= htmlspecialchars($errors['loan_days']) ?></div>
    <?php endif; ?>
  </div>
  <div class="mb-3">
    <label class="form-label" for="fine_per_day">Fine per day (GH₵) <span aria-hidden="true">*</span></label>
    <input class="form-control <?= isset($errors['fine_per_day']) ? 'is-invalid' : '' ?>" type="number" min="0" step="0.01" required aria-required="true" <?= isset($errors['fine_per_day']) ? 'aria-invalid="true" aria-describedby="fine_per_day-error"' : '' ?> id="fine_per_day" name="fine_per_day" value="<?= htmlspecialchars($settings['fine_per_day']) ?>">
    <?php if (isset($errors['fine_per_day'])): ?>
      <div class="invalid-feedback d-block" id="fine_per_day-error"><?= htmlspecialchars($errors['fine_per_day']) ?></div>
    <?php endif; ?>
  </div>
  <div>
    <button class="btn btn-primary" type="submit">Save settings</button>
  </div>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>