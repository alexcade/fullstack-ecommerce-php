<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/cartModel.php';

// Accions de la cistella: buidar, modificar quantitat i eliminar (Sessió 5 - 4.4 i 4.5)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartAction = $_POST['cart_action'] ?? '';
    $productId  = (int) ($_POST['product_id'] ?? 0);

    if ($cartAction === 'clear') {
        clearCart();
    } elseif ($cartAction === 'remove' && $productId > 0) {
        removeProductFromCart($productId);
    } elseif ($cartAction === 'update' && $productId > 0) {
        $quantity = (int) ($_POST['quantity'] ?? 0);
        updateProductQuantity($productId, $quantity);
    }

    header('Location: index.php?accio=cistella');
    exit;
}

$cartItems = [];
foreach (getCartItems() as $item) {
    $cartItems[] = [
        'id'        => $item['id'],
        'nom'       => htmlentities($item['nom'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'imatge'    => htmlentities($item['imatge'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'quantitat' => $item['quantitat'],
        'preu'      => number_format($item['preu'], 2, '.', ''),
        'subtotal'  => number_format($item['quantitat'] * $item['preu'], 2, '.', ''),
    ];
}

$summary = getCartSummary();
$cartTotalItems = $summary['total_items'];
$cartTotalPrice = number_format($summary['total_price'], 2, '.', '');
$isLoggedIn = isset($_SESSION['user_id']);

require __DIR__ . '/../view/cart.php';
