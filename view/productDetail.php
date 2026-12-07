<div class="box detail-container">
  <img src="<?= $product['imatge'] ?>" alt="<?= $product['nom'] ?>">

  <div class="detail-info">
    <span class="badge">Eco-Friendly &amp; Sostenible</span>
    <h2><?= $product['nom'] ?></h2>
    <p class="price"><?= $product['preu'] ?> €</p>
    <p><?= $product['descripcio'] ?></p>

    <!-- Formulari d'afegir al cabàs amb AJAX (Sessió 3 - 4.2 i Sessió 4 - 4.5) -->
    <form id="add-to-cart-form" method="post" action="index.php?accio=afegir-cabas" style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
      <input type="hidden" name="product_id" id="detail-product-id" value="<?= $product['id'] ?>">
      <label for="quantity" style="margin: 0;">Quantitat:</label>
      <input type="number" id="quantity" name="quantity" min="1" max="99" value="1" required>
      <button type="submit" class="btn">🛒 Afegir a la Cistella</button>
    </form>

    <div id="cart-feedback-msg" style="display: none;"></div>

    <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
      <button type="button" class="btn btn-secondary btn-back-category" data-category-id="<?= $product['categoria_id'] ?>">
        ← Tornar als productes
      </button>
      <a href="index.php?accio=cabas" class="btn">Anar a la Cistella →</a>
    </div>
  </div>
</div>
