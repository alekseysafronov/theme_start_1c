<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);
?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-brand">
                <?php $APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/logo.php'); ?>
                <p><?= Loc::getMessage('FOOTER_COPY') ?></p>
            </div>
            <div class="footer-nav">
                <?php
                $APPLICATION->IncludeComponent(
                    'bitrix:menu',
                    'bottom',
                    [
                        'ROOT_MENU_TYPE' => 'bottom',
                        'MAX_LEVEL' => 1,
                        'MENU_CACHE_TYPE' => 'A',
                        'MENU_CACHE_TIME' => 3600,
                        'MENU_CACHE_USE_GROUPS' => 'Y',
                        'DELAY' => 'N',
                        'ALLOW_MULTI_SELECT' => 'N',
                    ],
                    false
                );
                ?>
            </div>
            <div class="footer-contacts">
                <?php $APPLICATION->IncludeFile(SITE_TEMPLATE_PATH . '/include/contacts.php'); ?>
            </div>
        </div>
</footer>


</body>
</html>

