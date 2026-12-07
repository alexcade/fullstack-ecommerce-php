<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/userModel.php';

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = getUserByEmail($email);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['user_name'] = $user['nom'];

        header('Location: index.php?accio=portada');
        exit;
    } else {
        $errorMessage = "Correu electrònic o contrasenya incorrectes.";
    }
}

require __DIR__ . '/../view/login.php';
