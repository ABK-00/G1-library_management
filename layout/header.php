<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$pageTitle = $pageTitle ?? 'Library Management System';
$role = $_SESSION['role'] ?? null;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/G1-library_management/assets/css/style.css?v=2" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/G1-library_management/index.php">Library System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/G1-library_management/index.php">Catalogue</a></li>
        <?php if ($role === 'librarian'): ?>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/admin/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/admin/add-book.php">Add Book</a></li>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/admin/issue-loan.php">Issue Loan</a></li>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/admin/settings.php">Settings</a></li>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/logout.php">Logout</a></li>
        <?php elseif ($role === 'member'): ?>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/my-loans.php">My Loans</a></li>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/G1-library_management/register.php">Register</a></li>
        <?php endif; ?>
      <li class="nav-item"><button class="btn btn-outline-light btn-sm mt-1" id="themeToggle" type="button">Dark mode</button></li></ul>
    </div>
  </div>
</nav>
<main class="container py-4">
