<?php
$pageTitle = 'Return Book';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../auth/csrf.php';
require_role('librarian');

$loanId = filter_input(INPUT_GET, 'loan_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($loanId === false || $loanId === null) {
    http_response_code(404);
    require_once __DIR__ . '/../layout/header.php';
    echo '<div class="alert alert-danger" role="alert">Loan not found.</div>';
    require_once __DIR__ . '/../layout/footer.php';
    exit;
}

$errors = [];
$success = '';

$stmt = $pdo->prepare("SELECT fine_per_day FROM library_settings WHERE id = 1");
$stmt->execute();
$finePerDay = (float)($stmt->fetchColumn() ?: 0);
if ($finePerDay < 0) {
    $finePerDay = 0.0;
}

function load_loan(PDO $pdo, int $loanId): ?array
{
    $stmt = $pdo->prepare("
        SELECT l.id, l.book_id, l.member_id, l.borrowed_at, l.due_at, l.returned_at, l.fine_amount,
               b.title, b.author, u.full_name AS member_name, u.email AS member_email
        FROM loans l
        JOIN books b ON b.id = l.book_id
        JOIN users u ON u.id = l.member_id
        WHERE l.id = ?
    ");
    $stmt->execute([$loanId]);
    $loan = $stmt->fetch();

    return $loan ?: null;
}

$loan = load_loan($pdo, $loanId);
if (!$loan) {
    http_response_code(404);
    require_once __DIR__ . '/../layout/header.php';
    echo '<div class="alert alert-danger" role="alert">Loan not found.</div>';
    require_once __DIR__ . '/../layout/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if ($loan['returned_at'] !== null) {
        $errors[] = 'This book has already been returned.';
    } else {
        $returnedAt = date('Y-m-d');
        $due = new DateTimeImmutable($loan['due_at']);
        $returned = new DateTimeImmutable($returnedAt);
        $daysLate = $due < $returned ? (int)$due->diff($returned)->format('%a') : 0;
        $fine = round($daysLate * $finePerDay, 2);

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT id, returned_at FROM loans WHERE id = ? FOR UPDATE");
            $stmt->execute([$loanId]);
            $lockedLoan = $stmt->fetch();

            if (!$lockedLoan) {
                throw new RuntimeException('Loan not found.');
            }
            if ($lockedLoan['returned_at'] !== null) {
                $pdo->rollBack();
                $errors[] = 'This book has already been returned.';
            } else {
                $stmt = $pdo->prepare("SELECT id FROM books WHERE id = ? FOR UPDATE");
                $stmt->execute([$loan['book_id']]);
                if (!$stmt->fetch()) {
                    throw new RuntimeException('Book record not found.');
                }

                $stmt = $pdo->prepare("UPDATE loans SET returned_at = ?, fine_amount = ? WHERE id = ? AND returned_at IS NULL");
                $stmt->execute([$returnedAt, $fine, $loanId]);
                if ($stmt->rowCount() !== 1) {
                    throw new RuntimeException('This loan has already been returned.');
                }

                $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ? AND available_copies < total_copies");
                $stmt->execute([$loan['book_id']]);
                if ($stmt->rowCount() !== 1) {
                    throw new RuntimeException('Availability could not be restored safely.');
                }

                $pdo->commit();
                $loan = load_loan($pdo, $loanId);
                $success = 'Book returned successfully. Fine: GH₵ ' . number_format((float)$loan['fine_amount'], 2) . '.';
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Could not return this book. Please try again.';
            $loan = load_loan($pdo, $loanId) ?? $loan;
        }
    }
}

$today = date('Y-m-d');
$dueDate = new DateTimeImmutable($loan['due_at']);
$returnDate = $loan['returned_at'] ? new DateTimeImmutable($loan['returned_at']) : new DateTimeImmutable($today);
$daysLate = $dueDate < $returnDate ? (int)$dueDate->diff($returnDate)->format('%a') : 0;
$previewFine = $loan['returned_at'] !== null
    ? (float)$loan['fine_amount']
    : round($daysLate * $finePerDay, 2);

require_once __DIR__ . '/../layout/header.php';
?>
<h1 class="mb-4">Return Book</h1>

<?php if ($success): ?>
  <div class="alert alert-success" role="status"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php foreach ($errors as $error): ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<div class="card p-3">
  <dl class="row mb-0">
    <dt class="col-sm-3">Book</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($loan['title']) ?> by <?= htmlspecialchars($loan['author']) ?></dd>

    <dt class="col-sm-3">Member</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($loan['member_name']) ?> (<?= htmlspecialchars($loan['member_email']) ?>)</dd>

    <dt class="col-sm-3">Borrowed</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($loan['borrowed_at']) ?></dd>

    <dt class="col-sm-3">Due date</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($loan['due_at']) ?></dd>

    <dt class="col-sm-3">Return date</dt>
    <dd class="col-sm-9"><?= htmlspecialchars($loan['returned_at'] ?? $today) ?></dd>

    <dt class="col-sm-3">Days late</dt>
    <dd class="col-sm-9"><?= $daysLate ?></dd>

    <dt class="col-sm-3">Fine</dt>
    <dd class="col-sm-9">GH₵ <?= number_format($previewFine, 2) ?></dd>
  </dl>

  <?php if ($loan['returned_at'] === null): ?>
    <form method="post" class="mt-3">
      <?= csrf_field() ?>
      <button class="btn btn-success" type="submit">Confirm return</button>
      <a class="btn btn-outline-secondary" href="dashboard.php">Cancel</a>
    </form>
  <?php else: ?>
    <div class="alert alert-success mt-3 mb-0" role="status">Already returned on <?= htmlspecialchars($loan['returned_at']) ?>.</div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
