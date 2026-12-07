<?php
declare(strict_types=1);

require_once __DIR__ . '/connectabd.php';

/**
 * Obté totes les categories de la base de dades.
 */
function getCategories(): array {
    $conn = getDBConnection();
    $result = pg_query($conn, 'SELECT id, nom, descripcio, imatge FROM categoria ORDER BY id ASC');

    if (!$result) return [];
    return pg_fetch_all($result) ?: [];
}

/**
 * Obté una categoria pel seu identificador emprant consulta parametritzada i pg_fetch_assoc.
 */
function getCategoryById(int $categoryId): array|false {
    $conn = getDBConnection();
    $result = pg_query_params($conn, 'SELECT id, nom, descripcio, imatge FROM categoria WHERE id = $1', [$categoryId]);

    if (!$result) return false;
    return pg_fetch_assoc($result);
}

