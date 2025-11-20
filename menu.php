<?php
// menu.php

function renderMenu(string $activeMode, ?string $activeSort): void
{
    $items = [
        'view'   => 'Просмотр',
        'add'    => 'Добавление записи',
        'edit'   => 'Редактирование записи',
        'delete' => 'Удаление записи',
    ];

    $sortItems = [
        'added'     => 'По порядку добавления',
        'surname'   => 'По фамилии',
        'date'      => 'По дате рождения',
    ];

    ?>
    <header>
        <?php foreach ($items as $mode => $title): ?>
            <?php
            $class = ($mode === $activeMode) ? 'select' : '';
            $href  = 'index.php?mode=' . urlencode($mode);
            ?>
            <a href="<?= $href ?>" class="<?= $class ?>"><?= htmlspecialchars($title) ?></a>
        <?php endforeach; ?>
    </header>

    <?php if ($activeMode === 'view'): ?>
        <div class="submenu">
            <?php foreach ($sortItems as $sortKey => $title): ?>
                <?php
                $class = ($sortKey === ($activeSort ?? 'added')) ? 'select' : '';
                $href  = 'index.php?mode=view&sort=' . urlencode($sortKey);
                ?>
                <a href="<?= $href ?>" class="<?= $class ?>"><?= htmlspecialchars($title) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php
}
