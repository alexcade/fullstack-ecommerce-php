<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/categoryModel.php';

$rawCategories = getCategories();
$categories=[];

foreach($rawCategories as $cat){
    $categories[]=[
        'id'         => (int) $cat['id'],
        'nom'        => htmlentities((string) ($cat['nom'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'descripcio' => htmlentities((string) ($cat['descripcio'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'imatge'     => htmlentities((string) ($cat['imatge'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    ];
}
require __DIR__ . '/../view/categorias_list.php';
