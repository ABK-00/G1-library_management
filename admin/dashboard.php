<?php
$pageTitle = 'Dashboard';
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../auth/session.php';
require_role('librarian');

$totalBooks = (int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$onLoan = (int)$pdo->query("SELECT COUNT(*) FROM loans WHERE returned_at IS NULL")->fetchColumn();
$members = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
$overdue = $pdo->query("SELECT l.id AS loan_id, b.title, u.full_name, l.due_at FROM loans l JOIN books b ON b.id = l.book_id JOIN users u ON u.id = l.member_id WHERE l.returned_at IS NULL AND l.due_at < CURDATE() ORDER BY l.due_at ASC")->fetchAll();
$activeLoans = $pdo->query("SELECT l.id AS loan_id, b.title, u.full_name, l.borrowed_at, l.due_at FROM loans l JOIN books b ON b.id = l.book_id JOIN users u ON u.id = l.member_id WHERE l.returned_at IS NULL ORDER BY l.due_at ASC")->fetchAll();
$recent = $pdo->query("SELECT b.title, u.full_name, l.borrowed_at, l.returned_at FROM loans l JOIN books b ON b.id = l.book_id JOIN users u ON u.id = l.member_id ORDER BY COALESCE(l.returned_at, l.borrowed_at) DESC LIMIT 5")->fetchAll();

require __DIR__ . '/../layout/header.php';
?>
<h1 class="mb-4">Dashboard</h1>
<p>Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? 'Librarian') ?></p>

<p><a class="btn btn-success" href="export-catalogue.php">Export catalogue CSV</a></p>
<p><a class="btn btn-outline-success" href="export-loans.php">Export loans CSV</a></p>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card"><div class="card-body">
    <h5>Book titles</h5><p class="display-6"><?= $totalBooks ?></p>
  </div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body">
    <h5>On loan</h5><p class="display-6"><?= $onLoan ?></p>
  </div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body">
    <h5>Members</h5><p class="display-6"><?= $members ?></p>
  </div></div></div>
</div>

<?php if (isset($_GET['book_deleted'])): ?>
  <div class="alert alert-success" role="status">Book removed from the catalogue.</div>
<?php endif; ?>

<div class="row g-3 mb-4">
  <div class="col-12"><div class="card"><div class="card-body">
    <h5>Active loans</h5>
    <?php if (!$activeLoans): ?><p class="text-muted mb-0" role="status">No books are currently on loan.</p>
    <?php else: ?><ul class="list-group list-group-flush">
      <?php foreach ($activeLoans as $loan): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span><?= htmlspecialchars($loan['title']) ?> - <?= htmlspecialchars($loan['full_name']) ?> (due <?= htmlspecialchars($loan['due_at']) ?>)</span>
        <a class="btn btn-sm btn-success" href="return-loan.php?loan_id=<?= (int)$loan['loan_id'] ?>">Return</a>
      </li>
      <?php endforeach; ?></ul><?php endif; ?>
  </div></div></div>
</div>

<div class="row g-3">
  <div class="col-md-6"><div class="card"><div class="card-body">
    <h5>Overdue loans</h5>
    <?php if (!$overdue): ?><p class="text-muted mb-0" role="status">No overdue loans.</p>
    <?php else: ?><ul class="list-group list-group-flush">
      <?php foreach ($overdue as $o): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span><?= htmlspecialchars($o['title']) ?> - <?= htmlspecialchars($o['full_name']) ?> (due <?= htmlspecialchars($o['due_at']) ?>)</span>
        <a class="btn btn-sm btn-success" href="return-loan.php?loan_id=<?= (int)$o['loan_id'] ?>">Return</a>
      </li>
      <?php endforeach; ?></ul><?php endif; ?>
  </div></div></div>
  <div class="col-md-6"><div class="card"><div class="card-body">
    <h5>Recent loans / returns</h5>
    <?php if (!$recent): ?><p class="text-muted mb-0" role="status">No loans yet.</p>
    <?php else: ?><ul class="list-group list-group-flush">
      <?php foreach ($recent as $r): ?>
      <li class="list-group-item"><?= htmlspecialchars($r['title']) ?> - <?= htmlspecialchars($r['full_name']) ?>
        (<?= $r['returned_at'] ? 'returned ' . htmlspecialchars($r['returned_at']) : 'borrowed ' . htmlspecialchars($r['borrowed_at']) ?>)</li>
      <?php endforeach; ?></ul><?php endif; ?>
  </div></div></div>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>