// Load cart from localStorage
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Update cart count
function updateCartCount() {
  const count = document.getElementById("cart-count");
  if (count) count.textContent = cart.length;
}
updateCartCount();

// Add to cart buttons
document.querySelectorAll(".add-to-cart-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    const name = btn.dataset.name;
    const price = btn.dataset.price;

    cart.push({ name, price });
    localStorage.setItem("cart", JSON.stringify(cart));

    updateCartCount();
    alert(name + " added to cart");
  });
});

// Render cart page
const cartItems = document.getElementById("cart-items");
if (cartItems) {
  cartItems.innerHTML = cart.map(item =>
    `<p>${item.name} - $${item.price}</p>`
  ).join("");
}
