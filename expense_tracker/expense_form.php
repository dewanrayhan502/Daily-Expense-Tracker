<?php
/*
 * Shared form for add.php and edit.php (works for both expenses and incomes).
 * Expects: $type, $tx (array), $errors (array), $formTitle, $submitLabel
 */
$cats = categories_for($type);
?>
<div class="card form-card">
    <h2><?= h($formTitle) ?></h2>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <ul>
                <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="type" value="<?= h($type) ?>">

        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="150" required value="<?= h($tx['title']) ?>">

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <option value="">-- Select --</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?= h($c) ?>" <?= $tx['category'] === $c ? 'selected' : '' ?>><?= h($c) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="amount">Amount (<?= h(CURRENCY) ?>)</label>
        <input type="number" id="amount" name="amount" step="0.01" min="0.01" required value="<?= h($tx['amount']) ?>">

        <label for="tx_date">Date</label>
        <input type="date" id="tx_date" name="tx_date" required value="<?= h($tx['tx_date']) ?>">

        <label for="note">Note (optional)</label>
        <textarea id="note" name="note" rows="3"><?= h($tx['note']) ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= h($submitLabel) ?></button>
            <a href="<?= $type === 'income' ? 'incomes.php' : 'expenses.php' ?>" class="btn">Cancel</a>
        </div>
    </form>
</div>