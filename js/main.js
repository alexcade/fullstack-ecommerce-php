document.addEventListener("DOMContentLoaded", () => {
  const productsContainer = document.getElementById("products-container");
  const productsHeading = document.getElementById("products-heading");

  async function loadCategoryProducts(categoryId) {
    try {
      const response = await fetch(`index.php?accio=llistar-productes&category_id=${categoryId}`);
      const html = await response.text();
      productsHeading.textContent = "Productes de la Categoria";
      productsHeading.style.display = "block";
      productsContainer.innerHTML = html;
      productsHeading.scrollIntoView({ behavior: "smooth" });
    } catch (error) {
      productsContainer.innerHTML = '<p class="alert alert-error">Error en carregar els productes.</p>';
    }
  }

  async function loadProductDetail(productId) {
    try {
      const response = await fetch(`index.php?accio=detall-producte&product_id=${productId}`);
      const html = await response.text();
      productsHeading.textContent = "Detall del Producte";
      productsHeading.style.display = "block";
      productsContainer.innerHTML = html;
      productsHeading.scrollIntoView({ behavior: "smooth" });
    } catch (error) {
      productsContainer.innerHTML = '<p class="alert alert-error">Error en carregar el detall del producte.</p>';
    }
  }

  // Clic en una categoria 
  document.querySelectorAll(".category-card").forEach((card) => {
    card.addEventListener("click", (e) => {
      if (!e.target.closest(".category-trigger")) return;
      e.preventDefault();
      document.querySelectorAll(".category-card").forEach((c) => c.classList.remove("active-category"));
      card.classList.add("active-category");
      loadCategoryProducts(card.dataset.categoryId);
    });
  });

  if (productsContainer) {
    // Clic en producte o botó de tornar (Sessió 3 - 4.2)
    productsContainer.addEventListener("click", (e) => {
      const productTrigger = e.target.closest(".product-trigger");
      if (productTrigger) {
        e.preventDefault();
        loadProductDetail(productTrigger.dataset.productId);
        return;
      }

      const backBtn = e.target.closest(".btn-back-category");
      if (backBtn) {
        e.preventDefault();
        loadCategoryProducts(backBtn.dataset.categoryId);
      }
    });

    // Afegir a la cistella amb FETCH POST (Sessió 4 - 4.5 i 4.6)
    productsContainer.addEventListener("submit", async (e) => {
      const form = e.target.closest("#add-to-cart-form");
      if (!form) return;
      e.preventDefault();

      const productId = parseInt(form.querySelector("#detail-product-id").value, 10);
      const quantity = parseInt(form.querySelector("#quantity").value, 10);
      const feedbackBox = document.getElementById("cart-feedback-msg");

      try {
        const response = await fetch("index.php?accio=afegir-cistella", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ product_id: productId, quantity: quantity }),
        });
        const data = await response.json();

        feedbackBox.textContent = data.message;
        feedbackBox.className = data.success ? "alert alert-success" : "alert alert-error";
        feedbackBox.style.display = "block";

        if (data.success) {
          document.getElementById("cart-total-items").textContent = data.total_items;
          document.getElementById("cart-total-price").textContent = data.total_price;
        }
      } catch (error) {
        feedbackBox.textContent = "Error en afegir el producte a la cistella.";
        feedbackBox.className = "alert alert-error";
        feedbackBox.style.display = "block";
      }
    });
  }
});

// Menú desplegable d'usuari amb jQuery
$(document).ready(function () {
  $("#user-menu-btn").on("click", function (e) {
    e.preventDefault();
    $(".user-dropdown-content").slideToggle(200);
  });

  $(document).on("click", function (e) {
    if (!$(e.target).closest("#user-menu").length) {
      $(".user-dropdown-content").slideUp(200);
    }
  });
});
