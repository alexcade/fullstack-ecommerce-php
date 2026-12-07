<?php
declare(strict_types=1);

function getDBConnection() {
    static $conn = null;

    if ($conn !== null) {
        return $conn;
    }

    $host = "localhost";
    $port = "5432";
    $dbname = "pewpew_db";
    $user = "your_db_user";
    $password = "your_db_password";

    $conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password";
    $conn = @pg_connect($conn_string);

    if (!$conn) {
        die("Error de connexió a la BD: " . pg_last_error());
    }

    return $conn;
}
