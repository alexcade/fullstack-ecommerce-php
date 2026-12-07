<div class="box form-container">
  <h2 class="section-title">Registre d'Operador</h2>

  <?php if (!empty($successMessage)): ?>
    <div class="alert alert-success">
      <p><?= htmlentities($successMessage, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></p>
      <p style="margin-top: 0.5rem;"><a href="index.php?accio=login" class="btn">Iniciar Sessió Ara</a></p>
    </div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <strong>S'han detectat errors en el formulari:</strong>
      <ul style="margin-left: 1.2rem; margin-top: 0.4rem;">
        <?php foreach ($errors as $err): ?>
          <li><?= htmlentities($err, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <!-- Sessió 1 - 9.3.3 i Sessió 4 - 4.1: Validació a la banda del client -->
  <form id="register-form" action="index.php?accio=registre" method="post">
    <label for="name">Nom complet *</label>
    <input type="text" id="name" name="name" value="<?= $formData['name'] ?? '' ?>" required pattern="^[A-Za-zÀ-ÿ\s]+$" title="Només caràcters alfabètics i espais" placeholder="Ex: Alex Cadevall">

    <label for="email">Correu electrònic *</label>
    <input type="email" id="email" name="email" value="<?= $formData['email'] ?? '' ?>" required title="Ha de contenir un correu electrònic vàlid" placeholder="operador@pewpew.cat">

    <label for="password">Contrasenya *</label>
    <input type="password" id="password" name="password" required pattern="^[A-Za-z0-9]+$" title="Camp alfanumèric" placeholder="Contrasenya alfanumèrica">

    <label for="address">Adreça *</label>
    <input type="text" id="address" name="address" value="<?= $formData['address'] ?? '' ?>" required maxlength="30" pattern="^[A-Za-zÀ-ÿ0-9\s,.\-\/ºª]{1,30}$" title="Fins a 30 caràcters i espais" placeholder="Ex: Carrer de l'Olivera 12">

    <label for="city">Població *</label>
    <input type="text" id="city" name="city" value="<?= $formData['city'] ?? '' ?>" required maxlength="30" pattern="^[A-Za-zÀ-ÿ\s\-]{1,30}$" title="Fins a 30 caràcters i espais" placeholder="Ex: Cerdanyola del Vallès">

    <label for="postal_code">Codi Postal *</label>
    <input type="text" id="postal_code" name="postal_code" value="<?= $formData['postal_code'] ?? '' ?>" required pattern="^\d{5}$" maxlength="5" title="Exactament 5 dígits" placeholder="08193">

    <div id="client-validation-msg" class="alert alert-error" style="display: none;"></div>

    <button type="submit" class="btn" style="width: 100%;">Crear Compte</button>
  </form>
</div>
