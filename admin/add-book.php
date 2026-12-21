<?php
$pageTitle = 'Add Book';
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../auth/session.php';
require_role('librarian');

$errors = [];
$success = '';
$old = ['title'=>'','author'=>'','isbn'=>'','category'=>'','total_copies'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? '');
    if ($old['title'] === '') $errors['title'] = 'Title is required.';
    if ($old['author'] === '') $errors['author'] = 'Author is required.';
    if (!ctype_digit($old['total_copies']) || (int)$old['total_copies'] < 1)
        $errors['total_copies'] = 'Total copies must be at least 1.';

    if (!$errors && $old['isbn'] !== '') {
        $s = $pdo->prepare("SELECT id FROM books WHERE isbn = ?");
        $s->execute([$old['isbn']]);
        if ($s->fetch()) $errors['isbn'] = 'A book with this ISBN already exists.';
    }

    if (!$errors) {
        try {
            $copies = (int)$old['total_copies'];
            $s = $pdo->prepare("INSERT INTO books
                (title, author, isbn, category, total_copies, available_copies)
                VALUES (?, ?, ?, ?, ?, ?)");
            $s->execute([$old['title'], $old['author'],
                $old['isbn'] ?: null, $old['category'] ?: null, $copies, $copies]);
            $success = 'Book added to catalogue successfully.';
            $old = array_fill_keys(array_keys($old), '');
        } catch (PDOException $e) {
            $errors['isbn'] = $e->getCode() === '23000'
                ? 'A book with this ISBN already exists.'
                : 'Could not save book. Please try again.';
        }
    }
}
require __DIR__ . '/../layout/header.php';
?>
<h1 class="mb-4">Add Book</h1>
<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<form method="post" novalidate class="card p-3">
<?php foreach (['title'=>'Title','author'=>'Author','isbn'=>'ISBN','category'=>'Category'] as $name=>$label): ?>
  <div class="mb-3">
    <label class="form-label" for="<?= $name ?>"><?= $label ?></label>
    <input class="form-control" id="<?= $name ?>" name="<?= $name ?>"
      value="<?= htmlspecialchars($old[$name]) ?>">
    <?php if (!empty($errors[$name])): ?><div class="text-danger"><?= htmlspecialchars($errors[$name]) ?></div><?php endif; ?>
  </div>
<?php endforeach; ?>
  <div class="mb-3">
    <label class="form-label" for="total_copies">Total copies</label>
    <input class="form-control" type="number" min="1" id="total_copies" name="total_copies"
      value="<?= htmlspecialchars($old['total_copies']) ?>">
    <?php if (!empty($errors['total_copies'])): ?><div class="text-danger"><?= htmlspecialchars($errors['total_copies']) ?></div><?php endif; ?>
  </div>
  <button class="btn btn-primary" type="submit">Add book</button>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>