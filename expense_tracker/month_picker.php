<form method="get" class="month-picker">
    <label for="month">Month:</label>
    <input type="month" id="month" name="month" value="<?= h($month) ?>" onchange="this.form.submit()">
    <noscript><button type="submit" class="btn">Go</button></noscript>
</form>