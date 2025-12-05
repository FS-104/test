<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arComponentParameters = [
    "PARAMETERS" => [
        "SHAPE" => [
            "PARENT" => "BASE",
            "NAME" => "Фигура",
            "TYPE" => "LIST",
            "VALUES" => [
                "circle" => "Зеленый круг (по умолчанию)",
                "square" => "Красный квадрат"
            ],
            "DEFAULT" => "circle"
        ],
        "CACHE_TIME" => ["DEFAULT" => 3600]
    ]
];
?>