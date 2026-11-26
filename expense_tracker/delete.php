<?php
require 'config.php';
require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$id  = (int)($_POST['id'] ?? 0);
$row = get_by_id($pdo, $id);

if ($row) {
    $stmt = $pdo->prepare('DELETE FROM transactions WHERE id = ?');
    $stmt->execute([$id]);
    flash(ucfirst($row['type']) . ' deleted.');
    $page = $row['type'] === 'income' ? 'incomes.php' : 'expenses.php';
    redirect($page . '?month=' . substr($row['tx_date'], 0, 7));
}

flash('Record not found.');
redirect('index.php');