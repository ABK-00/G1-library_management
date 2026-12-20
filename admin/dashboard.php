<?php
$pageTitle = 'Dashboard';
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../auth/session.php';
require_role('librarian');

$totalBooks = (int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$onLoan = (int)$pdo->query("SELECT COUNT(*) FROM loans WHERE returned_at IS NULL")->fetchColumn();
$members = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();

require __DIR__ . '/../layout/header.php';
?>
<h1 class="mb-4">Dashboard</h1>
<p>Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? 'Librarian') ?></p>
<p><a class="btn btn-success" href="export-catalogue.php">Export catalogue CSV</a></p>
<p><a class="btn btn-outline-success" href="export-loans.php">Export loans CSV</a></p>
<div class="row g-3">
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
<?php require __DIR__ . '/../layout/footer.php'; ?>
