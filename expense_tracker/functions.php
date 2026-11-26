<?php
const EXPENSE_CATEGORIES = ['Food', 'Transport', 'Rent', 'Bills', 'Shopping', 'Health', 'Education', 'Entertainment', 'Other'];
const INCOME_CATEGORIES  = ['Salary', 'Business', 'Freelance', 'Gift', 'Investment', 'Other'];

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function money($n) {
    return CURRENCY . number_format((float)$n, 2);
}

function current_month() {
    $m = $_GET['month'] ?? date('Y-m');
    return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m) ? $m : date('Y-m');
}

function month_range($month) {
    $start = $month . '-01';
    $end   = date('Y-m-t', strtotime($start));
    return [$start, $end];
}

function categories_for($type) {
    return $type === 'income' ? INCOME_CATEGORIES : EXPENSE_CATEGORIES;
}

function get_transactions(PDO $pdo, $type, $month, $limit = null) {
    [$start, $end] = month_range($month);
    $sql = 'SELECT * FROM transactions WHERE type = ? AND tx_date BETWEEN ? AND ? ORDER BY tx_date DESC, id DESC';
    if ($limit) {
        $sql .= ' LIMIT ' . (int)$limit;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$type, $start, $end]);
    return $stmt->fetchAll();
}

function get_total(PDO $pdo, $type, $month) {
    [$start, $end] = month_range($month);
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type = ? AND tx_date BETWEEN ? AND ?');
    $stmt->execute([$type, $start, $end]);
    return (float)$stmt->fetchColumn();
}

function get_by_id(PDO $pdo, $id) {
    $stmt = $pdo->prepare('SELECT * FROM transactions WHERE id = ?');
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
}

/** Returns [cleanData, errors] */
function validate_transaction(array $in) {
    $type = ($in['type'] ?? '') === 'income' ? 'income' : 'expense';
    $data = [
        'type'     => $type,
        'title'    => trim($in['title'] ?? ''),
        'category' => trim($in['category'] ?? ''),
        'amount'   => trim($in['amount'] ?? ''),
        'tx_date'  => trim($in['tx_date'] ?? ''),
        'note'     => trim($in['note'] ?? ''),
    ];
    $errors = [];

    if ($data['title'] === '' || mb_strlen($data['title']) > 150) {
        $errors[] = 'Title is required (max 150 characters).';
    }
    if (!in_array($data['category'], categories_for($type), true)) {
        $errors[] = 'Please choose a valid category.';
    }
    if (!is_numeric($data['amount']) || (float)$data['amount'] <= 0) {
        $errors[] = 'Amount must be a number greater than 0.';
    }
    $d = DateTime::createFromFormat('Y-m-d', $data['tx_date']);
    if (!$d || $d->format('Y-m-d') !== $data['tx_date']) {
        $errors[] = 'Please enter a valid date.';
    }
    return [$data, $errors];
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function flash($msg = null) {
    if ($msg !== null) {
        $_SESSION['flash'] = $msg;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}