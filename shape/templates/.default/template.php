<?php if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die(); ?>
<link rel="stylesheet" href="<?= CUtil::GetAdditionalFileURL($templateFolder.'/style.css') ?>">

<div class="simple-shape">
    <?php if ($arResult['SHAPE'] === 'circle'): ?>
        <div class="simple-shape__circle"></div>
    <?php else: ?>
        <div class="simple-shape__square"></div>
    <?php endif; ?>
</div>