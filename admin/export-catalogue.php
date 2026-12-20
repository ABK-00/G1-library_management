<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../auth/session.php';
require_role('librarian');

$books = $pdo->query("SELECT title, author, isbn, category, publisher, published_year, shelf_location, total_copies, available_copies FROM books ORDER BY title")->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="catalogue-' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['title','author','isbn','category','publisher','published_year','shelf_location','total_copies','available_copies']);
foreach ($books as $b) { fputcsv($out, $b); }
fclose($out);
exit;
