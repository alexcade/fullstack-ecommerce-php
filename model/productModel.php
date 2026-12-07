<?php
declare(strict_types=1);

require_once __DIR__ . '/connectabd.php';

function getProductsByCategory(int $categoryId): array {
    $conn = getDBConnection();
    $sql = 'SELECT id, nom, descripcio, preu, imatge, categoria_id FROM producte WHERE categoria_id = $1 AND actiu = TRUE ORDER BY id ASC';
    $result = pg_query_params($conn, $sql, [$categoryId]);

    if (!$result) return [];
    return pg_fetch_all($result) ?: [];
}

function getProductById(int $productId): array|false {
    $conn = getDBConnection();
    $sql = 'SELECT id, nom, descripcio, preu, imatge, categoria_id FROM producte WHERE id = $1 AND actiu = TRUE';
    $result = pg_query_params($conn, $sql, [$productId]);

    if (!$result) return false;
    return pg_fetch_assoc($result);
}

function searchProducts(string $query): array {
    $conn = getDBConnection();
    $sql = 'SELECT id, nom, descripcio, preu, imatge, categoria_id
            FROM producte
            WHERE actiu = TRUE AND (nom ILIKE $1 OR descripcio ILIKE $1)
            ORDER BY id ASC';
    $result = pg_query_params($conn, $sql, ['%' . $query . '%']);

    if (!$result) return [];
    return pg_fetch_all($result) ?: [];
}
