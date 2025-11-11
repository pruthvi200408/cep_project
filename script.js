// 🛍️ Add to Cart + Buy Now Logic
document.querySelectorAll('.add-cart').forEach(btn => {
  btn.addEventListener('click', (e) => {
    const product = e.target.closest('.product');
    const sizeSelect = product.querySelector('select');
    const selectedSize = sizeSelect.value;

    if (selectedSize === "") {
      alert("⚠️ Please select a size before adding to cart.");
      return;
    }

    const name = product.querySelector('h2').textContent;
    const price = product.querySelectorAll('p')[1].textContent;

    // Get existing cart or create new one
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Add new item
    cart.push({ name, price, size: selectedSize });

    // Save cart to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    alert(`✅ ${name} (Size ${selectedSize}) added to your cart!`);
  });
});

// 🥿 Buy Now (requires size)
document.querySelectorAll('.buy-now').forEach(btn => {
  btn.addEventListener('click', (e) => {
    const product = e.target.closest('.product');
    const sizeSelect = product.querySelector('select');
    const selectedSize = sizeSelect.value;

    if (selectedSize === "") {
      alert("⚠️ Please select a size before proceeding to checkout.");
      return;
    }

    const name = product.querySelector('h2').textContent;
    const price = product.querySelectorAll('p')[1].textContent;

    localStorage.setItem('selectedProduct', JSON.stringify({
      name, price, size: selectedSize
    }));

    window.location.href = "checkout.html";
  });
});
