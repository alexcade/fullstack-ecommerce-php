<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/userModel.php';

$successMessage = '';
$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim((string) ($_POST['name'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $adreca   = trim((string) ($_POST['address'] ?? ''));
    $poblacio = trim((string) ($_POST['city'] ?? ''));
    $cp       = trim((string) ($_POST['postal_code'] ?? ''));

    // Validació a la banda del servidor
    if (!filter_var($nom, FILTER_VALIDATE_REGEXP, ['options' => ['regexp' => '/^[A-Za-zÀ-ÿ\s]+$/u']])) {
        $errors[] = "El nom només pot contenir lletres i espais.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El correu electrònic no és vàlid.";
    } elseif (getUserByEmail($email)) {
        $errors[] = "Aquest correu electrònic ja està registrat.";
    }
    if (!filter_var($password, FILTER_VALIDATE_REGEXP, ['options' => ['regexp' => '/^[A-Za-z0-9]+$/']])) {
        $errors[] = "La contrasenya ha de ser alfanumèrica.";
    }
    if ($adreca === '' || mb_strlen($adreca) > 30) {
        $errors[] = "L'adreça pot tenir fins a 30 caràcters.";
    }
    if ($poblacio === '' || mb_strlen($poblacio) > 30) {
        $errors[] = "La població pot tenir fins a 30 caràcters.";
    }
    if (!filter_var($cp, FILTER_VALIDATE_REGEXP, ['options' => ['regexp' => '/^\d{5}$/']])) {
        $errors[] = "El codi postal ha de tenir 5 dígits.";
    }

    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if (registerUser($nom, $email, $passwordHash, $adreca, $poblacio, $cp)) {
            $successMessage = "Compte creat correctament!";
        } else {
            $errors[] = "Error en desar l'usuari a la base de dades.";
        }
    }
}

require __DIR__ . '/../view/register.php';
