<section class="box hero-banner">
  <h2>Airsoft d'Alt Rendiment &amp; 100% Sostenible</h2>
  <p>Redueix la teva petjada de carboni al camp de joc amb municions biodegradables i peces 3D reciclades.</p>
</section>

<h2 class="section-title">Categories de Productes</h2>

<section class="grid-container" id="categories-grid">
  <?php if (!empty($categories)): ?>
    <?php foreach ($categories as $cat): ?>
      <article class="card category-card" data-category-id="<?= $cat['id'] ?>">
        <img src="<?= $cat['imatge'] ?>" alt="<?= $cat['nom'] ?>" class="category-trigger">
        <div class="card-body">
          <span class="badge">Eco-Tactical</span>
          <h3 class="category-trigger"><?= $cat['nom'] ?></h3>
          <p><?= $cat['descripcio'] ?></p>
          <button type="button" class="btn category-trigger">Explorar Categoria</button>
        </div>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
    <p>No s'han trobat categories disponibles a la base de dades.</p>
  <?php endif; ?>
</section>

<!-- Zona dinàmica on FETCH injecta els productes o el detall (Sessió 3 - 4.1 i 4.2) -->
<section id="catalog-dynamic-section">
  <h2 class="section-title" id="products-heading" style="display: none;">Productes de la Categoria</h2>
  <div id="products-container"></div>
</section>
