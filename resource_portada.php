<!DOCTYPE html>
<html lang="ca">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PewPew - Sustainable Airsoft Tactical Shop</title>
  <link rel="stylesheet" href="css/styles.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/main.js" defer></script>
</head>
<body>
  <header>
    <?php require __DIR__ . '/controller/menu_superior.php'; ?>
  </header>

  <main>
    <?php require __DIR__ . '/controller/llistar_categories.php'; ?>
  </main>

  <?php require __DIR__ . '/view/footer.php'; ?>
</body>
</html>
