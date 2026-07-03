document.addEventListener("DOMContentLoaded", function () {

  // DELETE PRODUCT
  document.querySelectorAll(".delete-product").forEach(function (button) {
    button.addEventListener("click", function (event) {
      event.preventDefault();
      event.stopPropagation();

      const productCard = button.closest(".product-card");

      if (productCard) {
        const confirmDelete = confirm("Do you want to delete this product?");

        if (confirmDelete) {
          productCard.remove();
          alert("Product deleted successfully.");
        }
      }
    });
  });

  // EDIT PRODUCT
  document.querySelectorAll(".edit-product").forEach(function (button) {
    button.addEventListener("click", function (event) {
      event.preventDefault();
      event.stopPropagation();

      const productCard = button.closest(".product-card");

      if (!productCard) {
        return;
      }

      const productName = productCard.querySelector("h5");
      const productPrice = productCard.querySelector("h4");

      const newName = prompt("Enter new product name:", productName.textContent);
      const newPrice = prompt("Enter new product price:", productPrice.textContent);

      if (newName !== null && newName.trim() !== "") {
        productName.textContent = newName;
      }

      if (newPrice !== null && newPrice.trim() !== "") {
        productPrice.textContent = newPrice;
      }

      alert("Product updated successfully.");
    });
  });

  // UPDATE ORDER STATUS
  document.querySelectorAll(".update-order").forEach(function (button) {
    button.addEventListener("click", function () {
      const orderCard = button.closest(".cart-item");

      if (!orderCard) {
        return;
      }

      const status = orderCard.querySelector(".order-status");

      if (status) {
        status.textContent = "Status: Delivered";
        button.textContent = "Delivered";
        button.disabled = true;

        alert("Order marked as delivered.");
      }
    });
  });

});
function logout() {
  localStorage.removeItem("currentUser");
  localStorage.removeItem("loggedInUser");
  localStorage.removeItem("isAdmin");

  window.location.href = "/index.html";
}