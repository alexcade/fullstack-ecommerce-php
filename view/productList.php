<?php if (!empty($categoryName)): ?>
  <div class="category-selected-banner">
    <span>Categoria seleccionada: <strong><?= $categoryName ?></strong></span>
  </div>
<?php endif; ?>

<?php if (!empty($products)): ?>
  <div class="grid-container">
    <?php foreach ($products as $prod): ?>
      <article class="card product-card" data-product-id="<?= $prod['id'] ?>">
        <img
          src="<?= $prod['imatge'] ?>"
          alt="<?= $prod['nom'] ?>"
          class="product-trigger"
          data-product-id="<?= $prod['id'] ?>"
        >
        <div class="card-body">
          <h3 class="product-trigger" data-product-id="<?= $prod['id'] ?>"><?= $prod['nom'] ?></h3>
          <p><?= $prod['descripcio'] ?></p>
          <p class="price"><?= $prod['preu'] ?> €</p>
          <a
            href="#"
            class="btn btn-detail product-trigger"
            data-product-id="<?= $prod['id'] ?>"
            data-id="<?= $prod['id'] ?>"
          >Ver Detall / Fitxa Tècnica</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <p class="empty-msg">No hi ha productes disponibles en aquesta categoria.</p>
<?php endif; ?>
