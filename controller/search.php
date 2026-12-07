<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/productModel.php';

$queryRaw = trim($_GET['q'] ?? '');
$searchTerm = htmlentities($queryRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8');

$products = [];
if ($queryRaw !== '') {
    foreach (searchProducts($queryRaw) as $prod) {
        $products[] = [
            'id'           => (int) $prod['id'],
            'nom'          => htmlentities($prod['nom'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'descripcio'   => htmlentities($prod['descripcio'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'preu'         => number_format((float) $prod['preu'], 2, '.', ''),
            'imatge'       => htmlentities($prod['imatge'] ?: 'img/bbs-portada.jpg', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'categoria_id' => (int) $prod['categoria_id'],
        ];
    }
}

$categoryName = '';

require __DIR__ . '/../view/searchResults.php';
