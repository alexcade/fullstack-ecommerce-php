<?php
declare(strict_types=1);

require_once __DIR__ . '/../model/userModel.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?accio=login');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$successMessage = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $adreca   = trim($_POST['address'] ?? '');
    $poblacio = trim($_POST['city'] ?? '');
    $cp       = trim($_POST['postal_code'] ?? '');

    if (!filter_var($nom, FILTER_VALIDATE_REGEXP, ['options' => ['regexp' => '/^[A-Za-zÀ-ÿ\s]+$/u']])) {
        $errors[] = "El nom només pot contenir lletres i espais.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El correu electrònic no és vàlid.";
    } else {
        $existing = getUserByEmail($email);
        if ($existing && (int) $existing['id'] !== $userId) {
            $errors[] = "Aquest correu electrònic ja està utilitzat per un altre compte.";
        }
    }
    if ($password !== '' && !filter_var($password, FILTER_VALIDATE_REGEXP, ['options' => ['regexp' => '/^[A-Za-z0-9]+$/']])) {
        $errors[] = "La nova contrasenya ha de ser alfanumèrica.";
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

    // Pujada de fotografia de perfil 
    $newImageName = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed, true)) {
            $errors[] = "Format d'imatge no permès (usa JPG, PNG, GIF o WEBP).";
        } else {
            $newImageName = 'user_' . $userId . '_' . time() . '.' . $ext;
            $destinationPath = $filesAbsolutePath . $newImageName;

            if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $destinationPath)) {
                $errors[] = "No s'ha pogut desar la imatge al servidor (comprova permisos de uploadedFiles).";
                $newImageName = null;
            }
        }
    }

    if (empty($errors)) {
        $passwordHash = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null;

        if (updateUser($userId, $nom, $email, $adreca, $poblacio, $cp, $passwordHash, $newImageName)) {
            $_SESSION['user_name'] = $nom;
            $successMessage = "Perfil actualitzat correctament!";
        } else {
            $errors[] = "Error en actualitzar les dades a la base de dades.";
        }
    }
}

$rawUser = getUserById($userId);
$user = [
    'nom'         => htmlentities($rawUser['nom'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    'email'       => htmlentities($rawUser['email'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    'adreca'      => htmlentities($rawUser['adreca'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    'poblacio'    => htmlentities($rawUser['poblacio'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    'codi_postal' => htmlentities($rawUser['codi_postal'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
    'imatge'      => !empty($rawUser['imatge'])
        ? htmlentities($rawUser['imatge'], ENT_QUOTES | ENT_HTML5, 'UTF-8')
        : '',
];

require __DIR__ . '/../view/profile.php';
