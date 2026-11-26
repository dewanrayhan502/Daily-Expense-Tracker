<?php
require 'config.php';
require 'functions.php';

$month = current_month();
$rows  = get_transactions($pdo, 'expense', $month);
$total = get_total($pdo, 'expense', $month);
$pageTitle = 'Expenses';

include 'header.php';
?>
<div class="page-head">
    <h2>Expenses</h2>
    <a href="add.php?type=expense" class="btn btn-primary">+ Add Expense</a>
</div>

<?php include 'month_picker.php'; ?>

<div class="card summary expense">
    <span>Total for <?= h(date('F Y', strtotime($month . '-01'))) ?></span>
    <strong><?= money($total) ?></strong>
</div>

<div class="card">
<?php if (!$rows): ?>
    <p class="empty">No expense records for this month.</p>
<?php else: ?>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>Date</th><th>Title</th><th>Category</th><th class="num">Amount</th><th>Note</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['tx_date']) ?></td>
                <td><?= h($r['title']) ?></td>
                <td><span class="badge"><?= h($r['category']) ?></span></td>
                <td class="num"><?= money($r['amount']) ?></td>
                <td><?= h($r['note']) ?></td>
                <td class="actions">
                    <a href="edit.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm">Edit</a>
                    <form method="post" action="delete.php" onsubmit="return confirm('Delete this record?');">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
</div>

<?php include 'footer.php'; ?>