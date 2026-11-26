<?php
require 'config.php';
require 'functions.php';

$id  = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$row = get_by_id($pdo, $id);

if (!$row) {
    flash('Record not found.');
    redirect('index.php');
}

$type   = $row['type'];
$errors = [];
$tx     = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_POST['type'] = $type; // type cannot be changed
    [$tx, $errors] = validate_transaction($_POST);

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE transactions SET title = ?, category = ?, amount = ?, tx_date = ?, note = ? WHERE id = ?'
        );
        $stmt->execute([$tx['title'], $tx['category'], $tx['amount'], $tx['tx_date'], $tx['note'], $id]);

        flash(ucfirst($type) . ' updated successfully.');
        $page = $type === 'income' ? 'incomes.php' : 'expenses.php';
        redirect($page . '?month=' . substr($tx['tx_date'], 0, 7));
    }
}

$pageTitle   = 'Edit ' . ucfirst($type);
$formTitle   = 'Edit ' . ucfirst($type);
$submitLabel = 'Update ' . ucfirst($type);

include 'header.php';
include 'expense_form.php';
include 'footer.php';