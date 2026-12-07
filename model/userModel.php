<?php
declare(strict_types=1);

require_once __DIR__ . '/connectabd.php';

function getUserByEmail(string $email): array|false {
    $conn = getDBConnection();
    $sql = 'SELECT id, nom, email, password, adreca, poblacio, codi_postal, imatge FROM usuari WHERE email = $1';
    $result = pg_query_params($conn, $sql, [$email]);

    if (!$result) return false;
    return pg_fetch_assoc($result);
}

function getUserById(int $id): array|false {
    $conn = getDBConnection();
    $sql = 'SELECT id, nom, email, adreca, poblacio, codi_postal, imatge FROM usuari WHERE id = $1';
    $result = pg_query_params($conn, $sql, [$id]);

    if (!$result) return false;
    return pg_fetch_assoc($result);
}

function registerUser(string $nom, string $email, string $passwordHash, string $adreca, string $poblacio, string $cp): bool {
    $conn = getDBConnection();
    $sql = 'INSERT INTO usuari (nom, email, password, adreca, poblacio, codi_postal) VALUES ($1, $2, $3, $4, $5, $6)';
    $result = pg_query_params($conn, $sql, [$nom, $email, $passwordHash, $adreca, $poblacio, $cp]);

    return $result !== false;
}

function updateUser(int $id, string $nom, string $email, string $adreca, string $poblacio, string $cp, ?string $passwordHash = null, ?string $imatge = null): bool {
    $conn = getDBConnection();

    if ($passwordHash !== null && $imatge !== null) {
        $sql = 'UPDATE usuari SET nom = $1, email = $2, adreca = $3, poblacio = $4, codi_postal = $5, password = $6, imatge = $7 WHERE id = $8';
        $params = [$nom, $email, $adreca, $poblacio, $cp, $passwordHash, $imatge, $id];
    } elseif ($passwordHash !== null) {
        $sql = 'UPDATE usuari SET nom = $1, email = $2, adreca = $3, poblacio = $4, codi_postal = $5, password = $6 WHERE id = $7';
        $params = [$nom, $email, $adreca, $poblacio, $cp, $passwordHash, $id];
    } elseif ($imatge !== null) {
        $sql = 'UPDATE usuari SET nom = $1, email = $2, adreca = $3, poblacio = $4, codi_postal = $5, imatge = $6 WHERE id = $7';
        $params = [$nom, $email, $adreca, $poblacio, $cp, $imatge, $id];
    } else {
        $sql = 'UPDATE usuari SET nom = $1, email = $2, adreca = $3, poblacio = $4, codi_postal = $5 WHERE id = $6';
        $params = [$nom, $email, $adreca, $poblacio, $cp, $id];
    }

    return pg_query_params($conn, $sql, $params) !== false;
}
