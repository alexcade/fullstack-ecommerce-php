<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/cartModel.php';
require_once __DIR__ . '/../model/userModel.php';

// Estat de sessió, foto de perfil i resum global de la cistella
$isLoggedIn = isset($_SESSION['user_id']);
$userName = '';
$userImage = '';

if ($isLoggedIn) {
    $userName = htmlentities((string) ($_SESSION['user_name'] ?? 'Usuari'), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // Si encara no tenim la imatge en sessió, la recuperem de la BD
    if (!isset($_SESSION['user_image'])) {
        $u = getUserById((int) $_SESSION['user_id']);
        $_SESSION['user_image'] = $u['imatge'] ?? '';
    }

    if (!empty($_SESSION['user_image'])) {
        $userImage = htmlentities((string) $_SESSION['user_image'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

$cartSummary = getCartSummary();
$cartTotalItems = $cartSummary['total_items'];
$cartTotalPrice = number_format($cartSummary['total_price'], 2, '.', '');

require __DIR__ . '/../view/header.php';
