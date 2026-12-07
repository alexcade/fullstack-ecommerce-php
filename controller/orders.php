<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/orderModel.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?accio=login');
    exit;
}

$rawOrders = getOrdersByUserId((int) $_SESSION['user_id']);
$orders = [];

foreach ($rawOrders as $ord) {
    $lines = [];
    foreach (getOrderLines((int) $ord['id']) as $line) {
        $lines[] = [
            'nom'          => htmlentities($line['nom_producte'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'quantitat'    => (int) $line['quantitat'],
            'preu_unitari' => number_format((float) $line['preu_unitari'], 2, '.', ''),
            'preu_total'   => number_format((float) $line['preu_total'], 2, '.', ''),
            'imatge'       => htmlentities($line['imatge'] ?: 'img/bbs-portada.jpg', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        ];
    }

    $orders[] = [
        'id'           => (int) $ord['id'],
        'data'         => date('d/m/Y H:i', strtotime($ord['data'])),
        'import_total' => number_format((float) $ord['import_total'], 2, '.', ''),
        'linies'       => $lines,
    ];
}

require __DIR__ . '/../view/orders.php';
