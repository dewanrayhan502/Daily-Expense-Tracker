<?php
require 'config.php';
require 'functions.php';

$type   = ($_GET['type'] ?? $_POST['type'] ?? 'expense') === 'income' ? 'income' : 'expense';
$errors = [];
$tx     = ['title' => '', 'category' => '', 'amount' => '', 'tx_date' => date('Y-m-d'), 'note' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$tx, $errors] = validate_transaction($_POST);
    $type = $tx['type'];

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO transactions (type, title, category, amount, tx_date, note) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$type, $tx['title'], $tx['category'], $tx['amount'], $tx['tx_date'], $tx['note']]);

        flash(ucfirst($type) . ' added successfully.');
        $page = $type === 'income' ? 'incomes.php' : 'expenses.php';
        redirect($page . '?month=' . substr($tx['tx_date'], 0, 7));
    }
}

$pageTitle   = 'Add ' . ucfirst($type);
$formTitle   = 'Add ' . ucfirst($type);
$submitLabel = 'Save ' . ucfirst($type);

include 'header.php';
include 'expense_form.php';
include 'footer.php';