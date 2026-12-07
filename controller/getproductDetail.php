<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/productModel.php';

$productId = (int) ($_GET['product_id'] ?? 0);
if ($productId <= 0) {
    http_response_code(400);
    echo "Producte no vàlid.";
    exit;
}

$rawProduct = getProductById($productId);
if (!$rawProduct) {
    http_response_code(404);
    echo "No s'ha trobat el producte.";
    exit;
}

$product = [
    'id'           => (int) $rawProduct['id'],
    'nom'          => htmlentities($rawProduct['nom'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    'descripcio'   => htmlentities($rawProduct['descripcio'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    'preu'         => number_format((float) $rawProduct['preu'], 2, '.', ''),
    'imatge'       => htmlentities($rawProduct['imatge'] ?: 'img/bbs-portada.jpg', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    'categoria_id' => (int) $rawProduct['categoria_id'],
];

require __DIR__ . '/../view/productDetail.php';
