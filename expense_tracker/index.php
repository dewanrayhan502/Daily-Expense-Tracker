<?php
require 'config.php';
require 'functions.php';

$month   = current_month();
$income  = get_total($pdo, 'income', $month);
$expense = get_total($pdo, 'expense', $month);
$balance = $income - $expense;

// Latest 5 of each
$recentExpenses = get_transactions($pdo, 'expense', $month, 5);
$recentIncomes  = get_transactions($pdo, 'income', $month, 5);

// Expense breakdown by category
[$start, $end] = month_range($month);
$stmt = $pdo->prepare(
    "SELECT category, SUM(amount) AS total FROM transactions
     WHERE type = 'expense' AND tx_date BETWEEN ? AND ?
     GROUP BY category ORDER BY total DESC"
);
$stmt->execute([$start, $end]);
$breakdown = $stmt->fetchAll();

$pageTitle = 'Dashboard';
include 'header.php';
?>
<div class="page-head">
    <h2>Dashboard</h2>
    <div>
        <a href="add.php?type=income" class="btn">+ Income</a>
        <a href="add.php?type=expense" class="btn btn-primary">+ Expense</a>
    </div>
</div>

<?php include 'month_picker.php'; ?>

<div class="grid-3">
    <div class="card stat income"><span>Income</span><strong><?= money($income) ?></strong></div>
    <div class="card stat expense"><span>Expenses</span><strong><?= money($expense) ?></strong></div>
    <div class="card stat balance <?= $balance < 0 ? 'negative' : '' ?>"><span>Balance</span><strong><?= money($balance) ?></strong></div>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Recent Expenses</h3>
        <?php if (!$recentExpenses): ?>
            <p class="empty">No expenses yet.</p>
        <?php else: ?>
            <ul class="list">
            <?php foreach ($recentExpenses as $r): ?>
                <li><span><?= h($r['title']) ?> <small><?= h($r['tx_date']) ?></small></span><strong><?= money($r['amount']) ?></strong></li>
            <?php endforeach; ?>
            </ul>
            <a href="expenses.php?month=<?= h($month) ?>">View all &rarr;</a>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>Recent Incomes</h3>
        <?php if (!$recentIncomes): ?>
            <p class="empty">No incomes yet.</p>
        <?php else: ?>
            <ul class="list">
            <?php foreach ($recentIncomes as $r): ?>
                <li><span><?= h($r['title']) ?> <small><?= h($r['tx_date']) ?></small></span><strong><?= money($r['amount']) ?></strong></li>
            <?php endforeach; ?>
            </ul>
            <a href="incomes.php?month=<?= h($month) ?>">View all &rarr;</a>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <h3>Spending by Category</h3>
    <?php if (!$breakdown): ?>
        <p class="empty">No expense data for this month.</p>
    <?php else: ?>
        <?php foreach ($breakdown as $b):
            $pct = $expense > 0 ? round($b['total'] / $expense * 100) : 0; ?>
            <div class="bar-row">
                <div class="bar-label"><span><?= h($b['category']) ?></span><span><?= money($b['total']) ?> (<?= $pct ?>%)</span></div>
                <div class="bar"><div class="bar-fill" style="width: <?= $pct ?>%"></div></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>