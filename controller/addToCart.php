<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/productModel.php';
require_once __DIR__ . '/../model/cartModel.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$productId = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);
$quantity  = filter_var($data['quantity'] ?? null, FILTER_VALIDATE_INT);

if (!$productId || !$quantity || $quantity < 1) {
    echo json_encode(['success' => false, 'message' => 'Dades no vàlides.']);
    exit;
}

$product = getProductById($productId);
if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Producte no trobat.']);
    exit;
}

addProductToCart($product, $quantity);
$summary = getCartSummary();

echo json_encode([
    'success'     => true,
    'message'     => 'Producte afegit a la cistella!',
    'total_items' => $summary['total_items'],
    'total_price' => number_format($summary['total_price'], 2, '.', ''),
]);
