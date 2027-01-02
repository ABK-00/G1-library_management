<?php
$pageTitle = 'Edit Book';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../auth/csrf.php';
require_role('librarian');

$bookId = filter_input(INPUT_GET, 'book_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($bookId === false || $bookId === null) {
    http_response_code(404);
    require_once __DIR__ . '/../layout/header.php';
    echo '<div class="alert alert-danger" role="alert">Book not found.</div>';
    require_once __DIR__ . '/../layout/footer.php';
    exit;
}

function load_book(PDO $pdo, int $bookId): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();

    return $book ?: null;
}

function active_loan_count(PDO $pdo, int $bookId): int
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE book_id = ? AND returned_at IS NULL");
    $stmt->execute([$bookId]);

    return (int)$stmt->fetchColumn();
}

$book = load_book($pdo, $bookId);
if (!$book) {
    http_response_code(404);
    require_once __DIR__ . '/../layout/header.php';
    echo '<div class="alert alert-danger" role="alert">Book not found.</div>';
    require_once __DIR__ . '/../layout/footer.php';
    exit;
}

$errors = [];
$success = '';
$old = [
    'title' => (string)$book['title'],
    'author' => (string)$book['author'],
    'isbn' => (string)($book['isbn'] ?? ''),
    'category' => (string)($book['category'] ?? ''),
    'publisher' => (string)($book['publisher'] ?? ''),
    'published_year' => (string)($book['published_year'] ?? ''),
    'shelf_location' => (string)($book['shelf_location'] ?? ''),
    'total_copies' => (string)$book['total_copies'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ? FOR UPDATE");
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();
        if (!$book) {
            throw new RuntimeException('Book not found.');
        }
        $onLoan = active_loan_count($pdo, $bookId);

        if ($action === 'delete') {
            if ($onLoan > 0) {
                $pdo->rollBack();
                $errors['delete'] = 'This book cannot be removed while ' . $onLoan . ' cop' . ($onLoan === 1 ? 'y is' : 'ies are') . ' on loan.';
            } else {
                $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
                $stmt->execute([$bookId]);
                $pdo->commit();
                header('Location: /G1-library_management/admin/dashboard.php?book_deleted=1');
                exit;
            }
        } elseif ($action === 'save') {
            foreach (array_keys($old) as $field) {
                $old[$field] = trim((string)($_POST[$field] ?? ''));
            }

            if ($old['title'] === '') {
                $errors['title'] = 'Title is required.';
            }
            if ($old['author'] === '') {
                $errors['author'] = 'Author is required.';
            }
            if (!ctype_digit($old['total_copies']) || (int)$old['total_copies'] < 1) {
                $errors['total_copies'] = 'Total copies must be at least 1.';
            }
            if ($old['published_year'] !== '' && !ctype_digit($old['published_year'])) {
                $errors['published_year'] = 'Published year must be a whole year.';
            }

            $totalCopies = ctype_digit($old['total_copies']) ? (int)$old['total_copies'] : 0;
            if (!$errors && $totalCopies < $onLoan) {
                $errors['total_copies'] = 'Total copies cannot be below the ' . $onLoan . ' cop' . ($onLoan === 1 ? 'y' : 'ies') . ' currently on loan.';
            }

            if (!$errors && $old['isbn'] !== '') {
                $stmt = $pdo->prepare("SELECT id FROM books WHERE isbn = ? AND id <> ?");
                $stmt->execute([$old['isbn'], $bookId]);
                if ($stmt->fetch()) {
                    $errors['isbn'] = 'Another book already uses this ISBN.';
                }
            }

            if ($errors) {
                $pdo->rollBack();
            } else {
                $availableCopies = $totalCopies - $onLoan;
                $stmt = $pdo->prepare("
                    UPDATE books
                    SET title = ?, author = ?, isbn = ?, category = ?, publisher = ?,
                        published_year = ?, shelf_location = ?, total_copies = ?, available_copies = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $old['title'],
                    $old['author'],
                    $old['isbn'] !== '' ? $old['isbn'] : null,
                    $old['category'] !== '' ? $old['category'] : null,
                    $old['publisher'] !== '' ? $old['publisher'] : null,
                    $old['published_year'] !== '' ? (int)$old['published_year'] : null,
                    $old['shelf_location'] !== '' ? $old['shelf_location'] : null,
                    $totalCopies,
                    $availableCopies,
                    $bookId,
                ]);

                $pdo->commit();
                $book = load_book($pdo, $bookId) ?? $book;
                $old = [
                    'title' => (string)$book['title'],
                    'author' => (string)$book['author'],
                    'isbn' => (string)($book['isbn'] ?? ''),
                    'category' => (string)($book['category'] ?? ''),
                    'publisher' => (string)($book['publisher'] ?? ''),
                    'published_year' => (string)($book['published_year'] ?? ''),
                    'shelf_location' => (string)($book['shelf_location'] ?? ''),
                    'total_copies' => (string)$book['total_copies'],
                ];
                $success = 'Book updated successfully.';
            }
        } else {
            $pdo->rollBack();
            $errors['action'] = 'Invalid action.';
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if (!isset($errors['delete'])) {
            $errors['save'] = 'Could not save changes. Please try again.';
        }
    }
}

$onLoanNow = active_loan_count($pdo, $bookId);
$bookDeleted = isset($_GET['book_deleted']);

require_once __DIR__ . '/../layout/header.php';
?>
<h1 class="mb-4">Edit Book</h1>

<?php if ($success): ?>
  <div class="alert alert-success" role="status"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php foreach (['save', 'action'] as $errorKey): ?>
  <?php if (!empty($errors[$errorKey])): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($errors[$errorKey]) ?></div>
  <?php endif; ?>
<?php endforeach; ?>
<?php if (!empty($errors['delete'])): ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($errors['delete']) ?></div>
<?php endif; ?>

<p class="text-muted">Currently on loan: <?= $onLoanNow ?>. Available: <?= (int)$book['available_copies'] ?> of <?= (int)$book['total_copies'] ?>.</p>
<p class="text-muted">Fields marked <span class="text-danger" aria-hidden="true">*</span> are required.</p>

<form method="post" novalidate class="card p-3 mb-3">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save">

  <?php foreach ([
      'title' => 'Title',
      'author' => 'Author',
      'isbn' => 'ISBN',
      'category' => 'Category',
      'publisher' => 'Publisher',
      'published_year' => 'Published year',
      'shelf_location' => 'Shelf location',
  ] as $name => $label): ?>
    <?php $required = in_array($name, ['title', 'author'], true); ?>
    <div class="mb-3">
      <label class="form-label" for="<?= $name ?>"><?= htmlspecialchars($label) ?><?php if ($required): ?> <span class="text-danger" aria-hidden="true">*</span><?php endif; ?></label>
      <input class="form-control<?= !empty($errors[$name]) ? ' is-invalid' : '' ?>" id="<?= $name ?>" name="<?= $name ?>"
             value="<?= htmlspecialchars($old[$name]) ?>"
             <?= $required ? 'required aria-required="true"' : '' ?>
             <?= !empty($errors[$name]) ? 'aria-invalid="true" aria-describedby="' . $name . '-error"' : '' ?>>
      <?php if (!empty($errors[$name])): ?><div class="invalid-feedback d-block" id="<?= $name ?>-error" role="alert"><?= htmlspecialchars($errors[$name]) ?></div><?php endif; ?>
    </div>
  <?php endforeach; ?>

  <div class="mb-3">
    <label class="form-label" for="total_copies">Total copies <span class="text-danger" aria-hidden="true">*</span></label>
    <input class="form-control<?= !empty($errors['total_copies']) ? ' is-invalid' : '' ?>" type="number" min="1" id="total_copies" name="total_copies"
           value="<?= htmlspecialchars($old['total_copies']) ?>" required aria-required="true"
           <?= !empty($errors['total_copies']) ? 'aria-invalid="true" aria-describedby="total_copies-error"' : '' ?>>
    <?php if (!empty($errors['total_copies'])): ?><div class="invalid-feedback d-block" id="total_copies-error" role="alert"><?= htmlspecialchars($errors['total_copies']) ?></div><?php endif; ?>
  </div>

  <div>
    <button class="btn btn-primary" type="submit">Save changes</button>
    <a class="btn btn-outline-secondary" href="/G1-library_management/index.php">Back to catalogue</a>
  </div>
</form>

<form method="post" class="card border-danger p-3" onsubmit="return confirm('Remove this book from the catalogue? This cannot be undone.');">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="delete">
  <h2 class="h5 text-danger">Remove book</h2>
  <p class="mb-3">Removal is blocked while any copies are on loan.</p>
  <button class="btn btn-outline-danger" type="submit" <?= $onLoanNow > 0 ? 'disabled' : '' ?>>Remove book</button>
</form>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
