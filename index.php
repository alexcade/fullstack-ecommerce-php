<?php
declare(strict_types=1);

ob_start();
session_start();

// Rutes de pujada i visualització de fitxers 
$filesAbsolutePath = __DIR__ . '/uploadedFiles/';
$filesPublicPath   = 'uploadedFiles/';

$accio = $_GET['accio'] ?? 'portada';

switch ($accio) {
    case 'llistar-categories':
        include __DIR__ . '/resource_llistar_categories.php';
        break;

    case 'llistar-productes':
        require __DIR__ . '/controller/getProducts.php';
        break;

    case 'detall-producte':
        require __DIR__ . '/controller/getproductDetail.php';
        break;

    case 'cercar':
        include __DIR__ . '/resource_cercar.php';
        break;

    case 'registre':
        include __DIR__ . '/resource_registre.php';
        break;

    case 'login':
        include __DIR__ . '/resource_login.php';
        break;

    case 'logout':
        require __DIR__ . '/controller/logout.php';
        break;

    case 'perfil':
        include __DIR__ . '/resource_perfil.php';
        break;

    case 'comandes':
        include __DIR__ . '/resource_comandes.php';
        break;

    case 'afegir-cistella':
        require __DIR__ . '/controller/addToCart.php';
        break;

    case 'cistella':
        include __DIR__ . '/resource_cistella.php';
        break;

    case 'confirmar-compra':
        include __DIR__ . '/resource_confirmacio.php';
        break;

    case 'portada':
    default:
        include __DIR__ . '/resource_portada.php';
        break;
}
