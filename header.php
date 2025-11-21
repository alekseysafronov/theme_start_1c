<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/assets/css/styles.css');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/assets/js/main.js');
?>
<!DOCTYPE html>
<html lang="<?= LANGUAGE_ID ?>">
<head>
    <meta charset="<?= LANG_CHARSET ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <?php $APPLICATION->ShowHead(); ?>
</head>
<body>
    <div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>

    <header class="site-header">
        <div class="container">
            <div class="logo">
                <a href="/"><?php $APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/logo.php'); ?></a>
            </div>
            <button
                class="nav-toggle"
                type="button"
                aria-expanded="false"
                aria-controls="primary-nav"
                data-nav-toggle
            >
                <span class="nav-toggle__box" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
                <span class="nav-toggle__label"><?= Loc::getMessage('HEADER_MENU_TOGGLE') ?? 'Меню'; ?></span>
            </button>
            <nav class="main-nav" id="primary-nav" data-nav>
                <button class="nav-close" type="button" aria-label="<?= Loc::getMessage('HEADER_MENU_CLOSE') ?? 'Закрыть меню'; ?>" data-nav-close>
                    <span></span>
                    <span></span>
                </button>
                <?php
                $APPLICATION->IncludeComponent(
                    'bitrix:menu',
                    'top',
                    [
                        'ROOT_MENU_TYPE' => 'top',
                        'MAX_LEVEL' => 2,
                        'MENU_CACHE_TYPE' => 'A',
                        'MENU_CACHE_TIME' => 3600,
                        'MENU_CACHE_USE_GROUPS' => 'Y',
                        'DELAY' => 'N',
                        'ALLOW_MULTI_SELECT' => 'N',
                    ],
                    false
                );
                ?>
            </nav>
            <div class="header-cta">
                <a class="btn" href="#feedback"><?= Loc::getMessage('HEADER_FEEDBACK_BTN') ?? 'Связаться'; ?></a>
            </div>
        </div>
    </header>

    <main class="site-main">
        <div class="container">

