<?php
$month     = $month ?? current_month();
$pageTitle = $pageTitle ?? 'Expense Tracker';
$current   = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1>💰 Expense Tracker</h1>
        <nav>
            <a href="index.php?month=<?= h($month) ?>"    class="<?= $current === 'index.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="expenses.php?month=<?= h($month) ?>" class="<?= $current === 'expenses.php' ? 'active' : '' ?>">Expenses</a>
            <a href="incomes.php?month=<?= h($month) ?>"  class="<?= $current === 'incomes.php' ? 'active' : '' ?>">Incomes</a>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($msg = flash()): ?>
    <div class="alert success"><?= h($msg) ?></div>
<?php endif; ?>