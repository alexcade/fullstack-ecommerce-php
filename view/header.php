  <div class="header-inner">
    <div class="header-left">
      <div class="logo">
        <a href="index.php?accio=portada">
          <span class="letter-p">P</span><span class="letter-e">E</span>W<span class="letter-p">P</span><span class="letter-e">E</span>W
        </a>
      </div>
      <nav class="nav-links">
        <a href="index.php?accio=portada">Inici</a>
        <a href="index.php?accio=llistar-categories">Categories</a>
      </nav>
    </div>

    <form action="index.php" method="get" class="header-search">
      <input type="hidden" name="accio" value="cercar">
      <input type="search" name="q" placeholder="Cercar productes..." required>
      <button type="submit" class="btn btn-sm">Cercar</button>
    </form>

    <div class="header-right">
      <?php if (!$isLoggedIn): ?>
        <a href="index.php?accio=login" class="nav-auth-link">Login</a>
        <a href="index.php?accio=registre" class="nav-auth-link">Registre</a>
      <?php endif; ?>

      <!-- Menú desplegable d'usuari amb jQuery (Sessió 3 - 4.4) -->
      <div id="user-menu">
        <a href="#" id="user-menu-btn" class="user-menu-trigger">
          <?php if ($isLoggedIn && $userImage !== ''): ?>
            <img src="<?= $filesPublicPath . $userImage ?>" alt="<?= $userName ?>" class="header-avatar">
          <?php endif; ?>
          <span><?= $isLoggedIn ? $userName : 'El meu compte' ?> ▾</span>
        </a>
        <div class="user-dropdown-content" style="display: none;">
          <?php if ($isLoggedIn): ?>
            <a href="index.php?accio=perfil">El meu compte</a>
            <a href="index.php?accio=comandes">Les meves compres</a>
            <a href="index.php?accio=logout">Tancar sessió</a>
          <?php else: ?>
            <a href="index.php?accio=login">Iniciar sessió</a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Resum global de la cistella visible des de tot el web (Sessió 4 - 4.6) -->
      <a href="index.php?accio=cistella" class="cart-btn" id="header-cart-summary">
        🛒 <span id="cart-total-items"><?= $cartTotalItems ?></span> · <span id="cart-total-price"><?= $cartTotalPrice ?></span> €
      </a>
    </div>
  </div>
