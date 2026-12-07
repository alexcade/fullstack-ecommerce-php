<section class="box">
  <h2 class="section-title">Les Meves Compres</h2>

  <?php if (!empty($orders)): ?>
    <?php foreach ($orders as $order): ?>
      <article class="order-card">
        <div class="order-header">
          <span><strong>Comanda #<?= $order['id'] ?></strong> · <?= $order['data'] ?></span>
          <span class="order-total">Total: <strong><?= $order['import_total'] ?> €</strong></span>
        </div>

        <div class="cart-list" style="margin-bottom: 0;">
          <?php foreach ($order['linies'] as $line): ?>
            <div class="cart-item">
              <img src="<?= $line['imatge'] ?>" alt="<?= $line['nom'] ?>" class="cart-item-img">
              <div class="cart-item-info">
                <h3><?= $line['nom'] ?></h3>
                <p class="cart-item-meta">
                  <?= $line['preu_unitari'] ?> € × <?= $line['quantitat'] ?> unitats
                </p>
              </div>
              <div class="cart-item-subtotal">
                <strong><?= $line['preu_total'] ?> €</strong>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="empty-msg">Encara no has realitzat cap comanda.</p>
    <p style="margin-top: 1.2rem;">
      <a href="index.php?accio=llistar-categories" class="btn">Explorar el Catàleg</a>
    </p>
  <?php endif; ?>
</section>
    