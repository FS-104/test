<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

$shape = ($arParams['SHAPE'] === 'square') ? 'square' : 'circle';

$arResult = [
    'SHAPE' => $shape
];

$this->IncludeComponentTemplate();
?>