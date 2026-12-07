<?php
declare(strict_types=1);

require_once __DIR__ . '/connectabd.php';

/**
 * Desa una comanda i les seves línies a PostgreSQL
 * Retorna l'ID de la comanda creada o false si hi ha error.
 */
function createOrder(int $userId, array $cartItems, float $totalPrice): int|false {
    $conn = getDBConnection();

    $sqlOrder = 'INSERT INTO comanda (import_total, usuari_id) VALUES ($1, $2) RETURNING id';
    $resOrder = pg_query_params($conn, $sqlOrder, [$totalPrice, $userId]);
    if (!$resOrder) return false;

    $row = pg_fetch_assoc($resOrder);
    $orderId = (int) $row['id'];

    $sqlLine = 'INSERT INTO linia_comanda (nom_producte, quantitat, preu_unitari, preu_total, comanda_id, producte_id)
                VALUES ($1, $2, $3, $4, $5, $6)';

    foreach ($cartItems as $item) {
        $lineTotal = $item['quantitat'] * $item['preu'];
        $resLine = pg_query_params($conn, $sqlLine, [
            $item['nom'],
            $item['quantitat'],
            $item['preu'],
            $lineTotal,
            $orderId,
            $item['id'],
        ]);
        if (!$resLine) return false;
    }

    return $orderId;
}

/**
 * Obté totes les comandes d'un usuari ordenades de més recent a més antiga
 */
function getOrdersByUserId(int $userId): array {
    $conn = getDBConnection();
    $sql = 'SELECT id, data, import_total FROM comanda WHERE usuari_id = $1 ORDER BY data DESC, id DESC';
    $result = pg_query_params($conn, $sql, [$userId]);

    if (!$result) return [];
    return pg_fetch_all($result) ?: [];
}

/**
 * Obté les línies (productes) d'una comanda concreta.
 */
function getOrderLines(int $orderId): array {
    $conn = getDBConnection();
    $sql = 'SELECT lc.nom_producte, lc.quantitat, lc.preu_unitari, lc.preu_total, p.imatge
            FROM linia_comanda lc
            LEFT JOIN producte p ON lc.producte_id = p.id
            WHERE lc.comanda_id = $1
            ORDER BY lc.id ASC';
    $result = pg_query_params($conn, $sql, [$orderId]);

    if (!$result) return [];
    return pg_fetch_all($result) ?: [];
}
