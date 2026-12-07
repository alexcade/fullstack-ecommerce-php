<section id="catalog-dynamic-section">
  <h2 class="section-title" id="products-heading">
    Resultats per a: "<?= $searchTerm ?>"
  </h2>

  <div id="products-container">
    <?php require __DIR__ . '/productList.php'; ?>
  </div>
</section>
