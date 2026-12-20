<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../auth/session.php';
require_role('librarian');

$stmt = $pdo->query("
  SELECT u.full_name AS member, u.email, b.title, b.isbn,
         l.borrowed_at, l.due_at, l.returned_at, l.fine_amount,
         i.full_name AS issued_by
  FROM loans l
  JOIN books b ON b.id = l.book_id
  JOIN users u ON u.id = l.member_id
  JOIN users i ON i.id = l.issued_by
  ORDER BY l.borrowed_at DESC
");
$loans = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="loans-' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['member','email','book','isbn','borrowed_at','due_at','returned_at','fine_amount','issued_by']);
foreach ($loans as $l) { fputcsv($out, $l); }
fclose($out);
exit;
