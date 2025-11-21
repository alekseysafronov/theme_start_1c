<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if (empty($arResult)) {
    return;
}
?>
<ul class="menu menu--bottom">
    <?php foreach ($arResult as $item): ?>
        <li class="menu__item<?= $item['SELECTED'] ? ' is-active' : '' ?>">
            <a class="menu__link" href="<?= $item['LINK'] ?>">
                <?= htmlspecialcharsbx($item['TEXT']) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

