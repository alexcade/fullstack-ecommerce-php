<?php
declare(strict_types=1);

function addProductToCart(array $product, int $quantity): void {
    $id = (int) $product['id'];

    if (isset($_SESSION['cistella'][$id])) {
        $_SESSION['cistella'][$id]['quantitat'] += $quantity;
    } else {
        $_SESSION['cistella'][$id] = [
            'id'        => $id,
            'nom'       => $product['nom'],
            'preu'      => (float) $product['preu'],
            'imatge'    => $product['imatge'] ?: 'img/bbs-portada.jpg',
            'quantitat' => $quantity,
        ];
    }
}

function updateProductQuantity(int $productId, int $quantity): void {
    if (!isset($_SESSION['cistella'][$productId])) return;

    if ($quantity <= 0) {
        unset($_SESSION['cistella'][$productId]);
    } else {
        $_SESSION['cistella'][$productId]['quantitat'] = $quantity;
    }
}

function removeProductFromCart(int $productId): void {
    unset($_SESSION['cistella'][$productId]);
}

function clearCart(): void {
    unset($_SESSION['cistella']);
}

function getCartItems(): array {
    return $_SESSION['cistella'] ?? [];
}

function getCartSummary(): array {
    $totalItems = 0;
    $totalPrice = 0.0;

    foreach (getCartItems() as $item) {
        $totalItems += $item['quantitat'];
        $totalPrice += $item['quantitat'] * $item['preu'];
    }

    return [
        'total_items' => $totalItems,
        'total_price' => $totalPrice,
    ];
}
