<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/productModel.php';
require_once __DIR__ . '/../model/categoryModel.php';

$categoryId = (int) ($_GET['category_id'] ?? 0);
if ($categoryId <= 0) {
    http_response_code(400);
    echo "Categoria no vàlida.";
    exit;
}

$rawCategory = getCategoryById($categoryId);
$categoryName = $rawCategory ? htmlentities($rawCategory['nom'], ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';

$products = [];
foreach (getProductsByCategory($categoryId) as $prod) {
    $products[] = [
        'id'           => (int) $prod['id'],
        'nom'          => htmlentities($prod['nom'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'descripcio'   => htmlentities($prod['descripcio'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'preu'         => number_format((float) $prod['preu'], 2, '.', ''),
        'imatge'       => htmlentities($prod['imatge'] ?: 'img/bbs-portada.jpg', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'categoria_id' => (int) $prod['categoria_id'],
    ];
}

require __DIR__ . '/../view/productList.php';
