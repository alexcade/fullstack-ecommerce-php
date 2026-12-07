<section class="box">
  <div class="cart-top-bar">
    <h2 class="section-title" style="margin-bottom: 0;">La Meva Cistella</h2>

    <?php if (!empty($cartItems)): ?>
      <!--  Buidar la cistella -->
      <form action="index.php?accio=cistella" method="post">
        <input type="hidden" name="cart_action" value="clear">
        <button type="submit" class="btn btn-danger">Buidar Cistella</button>
      </form>
    <?php endif; ?>
  </div>

  <?php if (!empty($cartItems)): ?>
    <div class="cart-list">
      <?php foreach ($cartItems as $item): ?>
        <article class="cart-item">
          <img src="<?= $item['imatge'] ?>" alt="<?= $item['nom'] ?>" class="cart-item-img">

          <div class="cart-item-info">
            <h3><?= $item['nom'] ?></h3>
            <p class="cart-item-meta">Preu unitari: <strong><?= $item['preu'] ?> €</strong></p>

            <!-- Modificar quantitat i eliminar producte -->
            <div class="cart-item-controls">
              <form action="index.php?accio=cistella" method="post" class="inline-form">
                <input type="hidden" name="cart_action" value="update">
                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                <input type="number" name="quantity" value="<?= $item['quantitat'] ?>" min="1" max="99" required>
                <button type="submit" class="btn btn-secondary btn-sm">Actualitzar</button>
              </form>

              <form action="index.php?accio=cistella" method="post" class="inline-form">
                <input type="hidden" name="cart_action" value="remove">
                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar producte">✕ Eliminar</button>
              </form>
            </div>
          </div>

          <div class="cart-item-subtotal">
            <span>Subtotal</span>
            <strong><?= $item['subtotal'] ?> €</strong>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="cart-summary-footer">
      <div>
        <p>Total de productes: <strong><?= $cartTotalItems ?></strong></p>
        <p class="cart-grand-total">Import total: <strong><?= $cartTotalPrice ?> €</strong></p>
      </div>

      <div class="cart-actions">
        <a href="index.php?accio=llistar-categories" class="btn btn-secondary">← Seguir comprant</a>

        <!--  Finalitzar compra (només si hi ha sessió iniciada) -->
        <?php if ($isLoggedIn): ?>
          <form action="index.php?accio=confirmar-compra" method="post">
            <button type="submit" class="btn">Finalitzar Compra</button>
          </form>
        <?php else: ?>
          <a href="index.php?accio=login" class="btn">Inicia sessió per comprar</a>
        <?php endif; ?>
      </div>
    </div>
  <?php else: ?>
    <p class="empty-msg">La teva cistella està buida actualment.</p>
    <p style="margin-top: 1.2rem;">
      <a href="index.php?accio=llistar-categories" class="btn">Explorar el Catàleg</a>
    </p>
  <?php endif; ?>
</section>
