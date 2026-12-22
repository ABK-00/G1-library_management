<?php
$pageTitle = 'My Loans';
require __DIR__ . '/config/config.php';
require __DIR__ . '/auth/session.php';
require_role('member');

$stmt = $pdo->prepare("
  SELECT b.title, b.author, l.borrowed_at, l.due_at, l.returned_at, l.fine_amount
  FROM loans l JOIN books b ON b.id = l.book_id
  WHERE l.member_id = ?
  ORDER BY l.returned_at IS NOT NULL, l.due_at ASC
");
$stmt->execute([$_SESSION['user_id']]);
$loans = $stmt->fetchAll();

require __DIR__ . '/layout/header.php';
?>
<h1 class="mb-4">My Loans</h1>
<?php if (!$loans): ?>
  <div class="alert alert-info" role="status">
    You have no loans yet. <a href="index.php">Browse the catalogue</a>
  </div>
<?php else: ?>
<div class="table-responsive">
  <table class="table table-striped">
    <caption class="visually-hidden">Your borrowed books, due dates, status and fines</caption>
    <thead>
      <tr>
        <th scope="col">Book</th>
        <th scope="col">Borrowed</th>
        <th scope="col">Due</th>
        <th scope="col">Status</th>
        <th scope="col">Fine</th>
      </tr>
    </thead>
    <tbody>
<?php foreach ($loans as $l): ?>
<tr>
  <td><?= htmlspecialchars($l['title']) ?><br><small class="text-muted"><?= htmlspecialchars($l['author']) ?></small></td>
  <td><?= htmlspecialchars($l['borrowed_at']) ?></td>
  <td><?= htmlspecialchars($l['due_at']) ?></td>
  <td>
    <?php if ($l['returned_at']): ?><span class="badge bg-success">Returned <?= htmlspecialchars($l['returned_at']) ?></span>
    <?php elseif ($l['due_at'] < date('Y-m-d')): ?><span class="badge bg-danger">Overdue</span>
    <?php else: ?><span class="badge bg-warning text-dark">On loan</span><?php endif; ?>
  </td>
  <td><?= $l['returned_at'] ? htmlspecialchars($l['fine_amount']) : '-' ?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/layout/footer.php'; ?>
