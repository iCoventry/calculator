<!-- ─── Calculator Buttons ─── -->
<form method="post" id="calc-form" class="p-3">
    <div class="grid grid-cols-4 gap-2">
        <?php
        $buttons = [
            ['AC', 'fn'], ['C', 'fn'],  ['⌫', 'fn'],  ['÷', 'op'],
            ['7', 'num'], ['8', 'num'], ['9', 'num'], ['×', 'op'],
            ['4', 'num'], ['5', 'num'], ['6', 'num'], ['-', 'op'],
            ['1', 'num'], ['2', 'num'], ['3', 'num'], ['+', 'op'],
            ['0', 'num', 'col-span-2'], ['.', 'num'], ['=', 'eq'],
        ];

        foreach ($buttons as $b):
            $label = $b[0];
            $type = $b[1];
            $extra = $b[2] ?? '';

            $btnValue = ($label === '⌫') ? 'C' : $label;

            $style = match($type) {
                'num' => $t['num_btn'],
                'op'  => $t['op_btn'],
                'fn'  => $t['fn_btn'],
                'eq'  => $t['eq_btn'],
            };
        ?>
            <button
                type="submit"
                name="btn"
                value="<?= htmlspecialchars($btnValue) ?>"
                data-key="<?= htmlspecialchars($btnValue) ?>"
                class="h-14 <?= $style ?> <?= $t['btn_radius'] ?> text-lg transition-all <?= $extra ?>"
            >
                <?= htmlspecialchars($label) ?>
            </button>
        <?php endforeach; ?>
    </div>
</form>
