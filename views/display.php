<!-- ─── Calculator Display ─── -->
<div class="<?= $t['display_bg'] ?> p-4">
    <?php if ($result_expr): ?>
        <div id="calc-expression" class="text-right text-sm truncate <?= $t['expr_tx'] ?> mb-1">
            <?= htmlspecialchars($result_expr) ?>
        </div>
    <?php else: ?>
        <div id="calc-expression" class="text-right text-sm truncate <?= $t['expr_tx'] ?> mb-1">
            <?= $_SESSION['expression'] ? htmlspecialchars($_SESSION['expression']) : '&nbsp;' ?>
        </div>
    <?php endif; ?>
    <div id="calc-display" class="text-right text-4xl font-light truncate <?= $t['display_tx'] ?>">
        <?= htmlspecialchars($display) ?>
    </div>
</div>
