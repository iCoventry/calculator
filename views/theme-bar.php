<!-- ─── Theme Selector ─── -->
<div class="<?= $t['theme_bar'] ?> p-3 flex gap-2 justify-center flex-wrap">
    <?php foreach ($themes as $key => $th): ?>
        <form method="post" class="inline">
            <button
                type="submit"
                name="theme"
                value="<?= $key ?>"
                class="px-3 py-1 text-xs rounded-full transition-all
                    <?= ($theme === $key) ? $t['active'] : $t['selector'] ?>"
            >
                <?= $th['icon'] ?> <?= $th['name'] ?>
            </button>
        </form>
    <?php endforeach; ?>
</div>
