<div class="box form-container">
  <h2 class="section-title">El Meu Compte</h2>

  <?php if (!empty($successMessage)): ?>
    <div class="alert alert-success">
      <?= htmlentities($successMessage, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <strong>S'han detectat errors:</strong>
      <ul style="margin-left: 1.2rem; margin-top: 0.4rem;">
        <?php foreach ($errors as $err): ?>
          <li><?= htmlentities($err, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if (!empty($user['imatge'])): ?>
    <div class="profile-avatar-box">
      <img src="<?= $filesPublicPath . $user['imatge'] ?>" alt="<?= $user['nom'] ?>" class="profile-avatar">
    </div>
  <?php endif; ?>

  <form action="index.php?accio=perfil" method="post" enctype="multipart/form-data">
    <label for="profile_image">Imatge de perfil</label>
    <input type="file" id="profile_image" name="profile_image" accept="image/*">

    <label for="name">Nom complet *</label>
    <input type="text" id="name" name="name" value="<?= $user['nom'] ?>" required pattern="^[A-Za-zÀ-ÿ\s]+$">

    <label for="email">Correu electrònic *</label>
    <input type="email" id="email" name="email" value="<?= $user['email'] ?>" required>

    <label for="password">Nova contrasenya (deixa-ho buit per no canviar-la)</label>
    <input type="password" id="password" name="password" pattern="^[A-Za-z0-9]+$" placeholder="Opcional (alfanumèrica)">

    <label for="address">Adreça *</label>
    <input type="text" id="address" name="address" value="<?= $user['adreca'] ?>" required maxlength="30">

    <label for="city">Població *</label>
    <input type="text" id="city" name="city" value="<?= $user['poblacio'] ?>" required maxlength="30">

    <label for="postal_code">Codi Postal *</label>
    <input type="text" id="postal_code" name="postal_code" value="<?= $user['codi_postal'] ?>" required pattern="^\d{5}$" maxlength="5">

    <button type="submit" class="btn" style="width: 100%;">Desar Canvis</button>
  </form>
</div>
