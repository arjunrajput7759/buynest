(function () {
  const cartToggle = document.getElementById("cartToggle");
  const cartPanel = document.getElementById("cartPanel");
  const cartBackdrop = document.getElementById("cartBackdrop");
  if (!cartToggle || !cartPanel || !cartBackdrop) return;

  function setCartOpen(open) {
    cartPanel.hidden = !open;
    cartBackdrop.hidden = !open;
    cartToggle.setAttribute("aria-expanded", String(open));
    if (open) {
      cartPanel.classList.add("is-open");
    } else {
      cartPanel.classList.remove("is-open");
    }
  }

  cartToggle.addEventListener("click", function () {
    setCartOpen(cartPanel.hidden);
  });
  cartBackdrop.addEventListener("click", function () {
    setCartOpen(false);
  });

  if (!cartPanel.hidden) {
    cartPanel.classList.add("is-open");
  }
})();
