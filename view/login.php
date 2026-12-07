<div class="box form-container">
  <h2 class="section-title">Inici de Sessió</h2>

  <?php if (!empty($errorMessage)): ?>
    <div class="alert alert-error">
      <?= htmlentities($errorMessage, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>
    </div>
  <?php endif; ?>


  <form id="login-form" action="index.php?accio=login" method="post">
    <label for="login-email">Correu electrònic *</label>
    <input type="email" id="login-email" name="email" required placeholder="operador@pewpew.cat">

    <label for="login-password">Contrasenya *</label>
    <input type="password" id="login-password" name="password" required placeholder="La teva contrasenya">

    <button type="submit" class="btn" style="width: 100%;">Entrar</button>
  </form>
</div>
