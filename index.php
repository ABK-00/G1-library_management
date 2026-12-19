<?php
$pageTitle = 'Home';
require __DIR__ . '/config/config.php';

$totalBooks = 0;
try { $totalBooks = (int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn(); } catch (PDOException $e) {}

require __DIR__ . '/layout/header.php';
?>
<div class="p-5 mb-4 bg-white border rounded-3">
  <h1 class="display-6">Welcome to the Library</h1>
  <p class="lead">Browse the catalogue, borrow books, and track your loans.</p>
  <p><span class="badge bg-primary"><?= $totalBooks ?> book title(s) in catalogue</span></p>
  <a class="btn btn-primary" href="login.php">Login</a>
  <a class="btn btn-outline-secondary" href="register.php">Register</a>
</div>
<?php require __DIR__ . '/layout/footer.php'; ?>
