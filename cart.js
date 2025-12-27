let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(name, price) {
    price = Number(price);

    let existing = cart.find(item => item.name === name);

    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({
            name: name,
            price: price,
            qty: 1
        });
    }

    localStorage.setItem("cart", JSON.stringify(cart));

    // 🔥 SEND CART TO PHP SESSION
    fetch("store_cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(cart)
    });

    showCartMessage(name + " added to cart");
    updateCartCount();
}

function showCartMessage(message) {
    const msg = document.getElementById("cart-message");
    if (!msg) return;

    msg.textContent = message;
    msg.classList.add("show");

    setTimeout(() => {
        msg.classList.remove("show");
    }, 2000);
}

function updateCartCount() {
    const badge = document.getElementById("cart-count");
    if (!badge) return;

    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    badge.textContent = totalQty;
}
