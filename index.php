<?php
$pageTitle = 'Home';
require __DIR__ . '/config/config.php';

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 2;

$where = []; $params = [];
if ($q !== '') {
    $where[] = "(title LIKE ? OR author LIKE ? OR isbn LIKE ?)";
    $like = "%$q%"; $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($category !== '') { $where[] = "category = ?"; $params[] = $category; }
$whereSql = $where ? "WHERE " . implode(" AND ", $where) : "";

$total = 0; $books = []; $categories = [];
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM books $whereSql");
    $stmt->execute($params);
    $total = (int)$stmt->fetchColumn();
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = min($page, $totalPages);

    $stmt = $pdo->prepare("SELECT * FROM books $whereSql ORDER BY title LIMIT :limit OFFSET :offset");
    foreach ($params as $i => $v) { $stmt->bindValue($i + 1, $v); }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
    $stmt->execute();
    $books = $stmt->fetchAll();

    $categories = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
    $totalBooks = (int)$pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
} catch (PDOException $e) { $totalBooks = 0; }

require __DIR__ . '/layout/header.php';
?>
<div class="p-4 mb-4 bg-white border rounded-3">
  <h1 class="display-6">Welcome to the Library</h1>
  <p class="lead"><?= $totalBooks ?> book title(s) in catalogue</p>
</div>

<form method="get" class="row g-2 mb-4" role="search">
  <div class="col-md-6">
    <label class="visually-hidden" for="catalogue-search">Search catalogue</label>
    <input class="form-control" id="catalogue-search" type="search" name="q" placeholder="Search title, author or ISBN" value="<?= htmlspecialchars($q) ?>">
  </div>
  <div class="col-md-3">
    <label class="visually-hidden" for="catalogue-category">Category</label>
    <select class="form-select" id="catalogue-category" name="category">
      <option value="">All categories</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= htmlspecialchars($c) ?>" <?= $c === $category ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <button class="btn btn-primary" type="submit">Search</button>
    <a class="btn btn-outline-secondary" href="index.php">Clear</a>
  </div>
</form>

<?php if (!$books): ?>
  <div class="alert alert-info" role="status">
    <?php if ($totalBooks === 0): ?>
      No books are in the catalogue yet.
    <?php else: ?>
      No books match your search. <a href="index.php">Clear search</a>
    <?php endif; ?>
  </div>
  <?php else: ?>
<div class="row g-3">
<?php foreach ($books as $b): ?>
  <div class="col-md-4"><div class="card h-100"><div class="card-body">
    <h5 class="card-title"><?= htmlspecialchars($b['title']) ?></h5>
    <p class="mb-1"><?= htmlspecialchars($b['author']) ?> (<?= (int)$b['published_year'] ?>)</p>
    <span class="badge bg-secondary"><?= htmlspecialchars($b['category']) ?></span>
    <?php if ((int)$b['available_copies'] > 0): ?>
      <span class="badge bg-success">Available <?= (int)$b['available_copies'] ?>/<?= (int)$b['total_copies'] ?></span>
    <?php else: ?>
      <span class="badge bg-dark">On loan</span>
    <?php endif; ?>
        <?php if ($role === 'librarian'): ?>
      <div class="mt-3 d-flex gap-2 flex-wrap">
        <?php if ((int)$b['available_copies'] > 0): ?>
          <a class="btn btn-sm btn-primary" href="admin/issue-loan.php?book_id=<?= (int)$b['id'] ?>">Issue</a>
        <?php endif; ?>
        <a class="btn btn-sm btn-outline-secondary" href="admin/edit-book.php?book_id=<?= (int)$b['id'] ?>">Edit</a>
      </div>
    <?php endif; ?>
  </div></div></div>
<?php endforeach; ?>
</div>

<nav class="mt-4"><ul class="pagination">
<?php for ($i = 1; $i <= $totalPages; $i++): ?>
  <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?<?= http_build_query(['q'=>$q,'category'=>$category,'page'=>$i]) ?>"><?= $i ?></a></li>
<?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php require __DIR__ . '/layout/footer.php'; ?>
