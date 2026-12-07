<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/cartModel.php';
require_once __DIR__ . '/../model/orderModel.php';

// Un usuari que no hagi iniciat sessió no pot fer una comanda
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?accio=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartItems = getCartItems();
    if (empty($cartItems)) {
        header('Location: index.php?accio=cistella');
        exit;
    }

    $summary = getCartSummary();
    $orderId = createOrder((int) $_SESSION['user_id'], $cartItems, $summary['total_price']);

    if ($orderId !== false) {
        // Desem un resum temporal per mostrar-lo a la pàgina de confirmació i buidem la cistella
        $_SESSION['last_order'] = [
            'id'    => $orderId,
            'total' => number_format($summary['total_price'], 2, '.', ''),
            'items' => array_values($cartItems),
        ];
        clearCart();

        header('Location: index.php?accio=confirmar-compra');
        exit;
    }

    $errorMessage = "S'ha produït un error en desar la comanda.";
}

$lastOrder = $_SESSION['last_order'] ?? null;
if ($lastOrder === null && empty($errorMessage)) {
    header('Location: index.php?accio=portada');
    exit;
}

// Escapem els noms dels productes del resum abans de pintar la vista
$orderSummary = null;
if ($lastOrder !== null) {
    $items = [];
    foreach ($lastOrder['items'] as $item) {
        $items[] = [
            'nom'       => htmlentities($item['nom'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'quantitat' => (int) $item['quantitat'],
            'preu'      => number_format((float) $item['preu'], 2, '.', ''),
            'subtotal'  => number_format($item['quantitat'] * $item['preu'], 2, '.', ''),
        ];
    }
    $orderSummary = [
        'id'    => (int) $lastOrder['id'],
        'total' => $lastOrder['total'],
        'items' => $items,
    ];
}

require __DIR__ . '/../view/orderConfirmation.php';
