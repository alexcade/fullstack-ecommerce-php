<section class="box">
  <h2 class="section-title">Confirmació de la Comanda</h2>

  <?php if (!empty($errorMessage)): ?>
    <div class="alert alert-error">
      <?= htmlentities($errorMessage, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>
    </div>
  <?php elseif ($orderSummary !== null): ?>
    <div class="alert alert-success">
      <strong>La compra s'ha finalitzat correctament!</strong>
      <p style="margin-top: 0.4rem;">Número de comanda: <strong>#<?= $orderSummary['id'] ?></strong></p>
    </div>

    <div class="cart-list" style="margin-top: 1.2rem;">
      <?php foreach ($orderSummary['items'] as $item): ?>
        <div class="cart-item">
          <div class="cart-item-info">
            <h3><?= $item['nom'] ?></h3>
            <p class="cart-item-meta"><?= $item['preu'] ?> € × <?= $item['quantitat'] ?> unitats</p>
          </div>
          <div class="cart-item-subtotal">
            <strong><?= $item['subtotal'] ?> €</strong>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="cart-summary-footer">
      <p class="cart-grand-total">Import total pagat: <strong><?= $orderSummary['total'] ?> €</strong></p>
      <div class="cart-actions">
        <a href="index.php?accio=comandes" class="btn btn-secondary">Veure Les Meves Compres</a>
        <a href="index.php?accio=portada" class="btn">Tornar a la Botiga</a>
      </div>
    </div>
  <?php endif; ?>
</section>
