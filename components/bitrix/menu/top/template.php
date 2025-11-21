<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if (empty($arResult)) {
    return;
}

$previousLevel = 0;
?>
<ul class="menu menu--top" data-nav-menu>
    <?php foreach ($arResult as $item): ?>
        <?php if ($previousLevel && $item['DEPTH_LEVEL'] < $previousLevel): ?>
            <?= str_repeat('</ul></li>', $previousLevel - $item['DEPTH_LEVEL']); ?>
        <?php endif; ?>

        <?php
        $isParent = !empty($item['IS_PARENT']);
        $classes = [
            'menu__item',
            'depth-' . (int)$item['DEPTH_LEVEL'],
        ];

        if ($item['SELECTED']) {
            $classes[] = 'is-active';
        }

        if ($isParent) {
            $classes[] = 'has-children';
        }
        ?>

        <?php if ($isParent): ?>
            <li class="<?= implode(' ', $classes) ?>">
                <a class="menu__link" href="<?= $item['LINK'] ?>">
                    <?= htmlspecialcharsbx($item['TEXT']) ?>
                </a>
                <button
                    class="menu__dropdown-toggle"
                    type="button"
                    aria-expanded="false"
                    aria-label="Подменю «<?= htmlspecialcharsbx($item['TEXT']) ?>»"
                >
                    <span></span>
                </button>
                <ul class="menu menu--dropdown">
        <?php else: ?>
            <li class="<?= implode(' ', $classes) ?>">
                <a class="menu__link" href="<?= $item['LINK'] ?>">
                    <?= htmlspecialcharsbx($item['TEXT']) ?>
                </a>
            </li>
        <?php endif; ?>

        <?php $previousLevel = $item['DEPTH_LEVEL']; ?>
    <?php endforeach; ?>

    <?php if ($previousLevel > 1): ?>
        <?= str_repeat('</ul></li>', $previousLevel - 1); ?>
    <?php endif; ?>
</ul>
