<?php
$pageTitle = 'Issue Loan';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../auth/csrf.php';
require_role('librarian');

$errors = [];
$success = '';
$old = [
    'book_id' => (string)($_GET['book_id'] ?? ''),
    'member_id' => '',
];

$stmt = $pdo->query("SELECT loan_days FROM library_settings WHERE id = 1");
$loanDays = (int)($stmt->fetchColumn() ?: 14);
if ($loanDays < 1) $loanDays = 14;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $old['book_id'] = trim($_POST['book_id'] ?? '');
    $old['member_id'] = trim($_POST['member_id'] ?? '');

    $bookId = filter_var($old['book_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $memberId = filter_var($old['member_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($bookId === false) $errors['book_id'] = 'Please select a book.';
    if ($memberId === false) $errors['member_id'] = 'Please select a member.';

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT id, title, available_copies FROM books WHERE id = ? FOR UPDATE");
            $stmt->execute([$bookId]);
            $book = $stmt->fetch();

            $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE id = ? AND role = 'member'");
            $stmt->execute([$memberId]);
            $member = $stmt->fetch();

            if (!$book) {
                $errors['book_id'] = 'Selected book does not exist.';
            } elseif ((int)$book['available_copies'] < 1) {
                $errors['book_id'] = 'No copies of this book are available.';
            }

            if (!$member) {
                $errors['member_id'] = 'Selected member does not exist.';
            }

            if (!$errors) {
                $stmt = $pdo->prepare("SELECT id FROM loans WHERE book_id = ? AND member_id = ? AND returned_at IS NULL LIMIT 1");
                $stmt->execute([$bookId, $memberId]);
                if ($stmt->fetch()) {
                    $errors['member_id'] = 'This member already has this book on loan.';
                }
            }

            if ($errors) {
                $pdo->rollBack();
            } else {
                $borrowedAt = date('Y-m-d');
                $dueAt = date('Y-m-d', strtotime('+' . $loanDays . ' days'));

                $stmt = $pdo->prepare("INSERT INTO loans (book_id, member_id, issued_by, borrowed_at, due_at) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$bookId, $memberId, (int)$_SESSION['user_id'], $borrowedAt, $dueAt]);

                $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0");
                $stmt->execute([$bookId]);
                if ($stmt->rowCount() !== 1) {
                    throw new RuntimeException('Book is no longer available.');
                }

                $pdo->commit();
                $success = 'Loan issued: ' . $book['title'] . ' to ' . $member['full_name'] . '. Due ' . $dueAt . '.';
                $old = ['book_id' => '', 'member_id' => ''];
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors['book_id'] = 'Could not issue this loan. Please try again.';
        }
    }
}

$books = $pdo->query("SELECT id, title, author, available_copies FROM books ORDER BY title")->fetchAll();
$members = $pdo->query("SELECT id, full_name, email FROM users WHERE role = 'member' ORDER BY full_name")->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>
<h1 class="mb-4">Issue Loan</h1>

<?php if ($success): ?>
  <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="post" novalidate class="card p-3">
  <?= csrf_field() ?>

  <div class="mb-3">
    <label class="form-label" for="book_id">Book <span class="text-danger">*</span></label>
    <select class="form-select <?= isset($errors['book_id']) ? 'is-invalid' : '' ?>" id="book_id" name="book_id" required>
      <option value="">Select a book</option>
      <?php foreach ($books as $book): ?>
        <option value="<?= (int)$book['id'] ?>" <?= $old['book_id'] === (string)$book['id'] ? 'selected' : '' ?> <?= (int)$book['available_copies'] < 1 ? 'disabled' : '' ?>>
          <?= htmlspecialchars($book['title']) ?> by <?= htmlspecialchars($book['author']) ?> (<?= (int)$book['available_copies'] ?> available)
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors['book_id'])): ?><div class="invalid-feedback d-block"><?= htmlspecialchars($errors['book_id']) ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label" for="member_id">Member <span class="text-danger">*</span></label>
    <select class="form-select <?= isset($errors['member_id']) ? 'is-invalid' : '' ?>" id="member_id" name="member_id" required>
      <option value="">Select a member</option>
      <?php foreach ($members as $member): ?>
        <option value="<?= (int)$member['id'] ?>" <?= $old['member_id'] === (string)$member['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($member['full_name']) ?> (<?= htmlspecialchars($member['email']) ?>)
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errors['member_id'])): ?><div class="invalid-feedback d-block"><?= htmlspecialchars($errors['member_id']) ?></div><?php endif; ?>
  </div>

  <p class="text-muted">Loan period: <?= $loanDays ?> days. Due date will be <?= date('Y-m-d', strtotime('+' . $loanDays . ' days')) ?>.</p>

  <button class="btn btn-primary" type="submit">Issue Loan</button>
</form>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>