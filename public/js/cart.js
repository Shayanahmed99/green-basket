(function () {
    const storageKey = "green-basket-cart";
    const token = document.querySelector('meta[name="csrf-token"]')?.content || "";

    function readCart() {
        try {
            return JSON.parse(localStorage.getItem(storageKey) || "[]");
        } catch {
            return [];
        }
    }

    function writeCart(items) {
        localStorage.setItem(storageKey, JSON.stringify(items));
        updateCount(items);
    }

    function updateCount(items = readCart()) {
        document.querySelectorAll(".cart-count").forEach(element => {
            element.textContent = items.reduce((total, item) => total + item.quantity, 0);
        });
    }

    function openCart() {
        let drawer = document.getElementById("cart-drawer");
        if (!drawer) {
            drawer = document.createElement("aside");
            drawer.id = "cart-drawer";
            drawer.innerHTML = `
                <div class="cart-panel">
                    <button class="cart-close" aria-label="Close cart">&times;</button>
                    <h2>Your basket</h2>
                    <div class="cart-items"></div>
                    <p class="cart-total"></p>
                    <button class="checkout-button">Place order</button>
                    <p class="cart-message" role="status"></p>
                </div>`;
            document.body.appendChild(drawer);
            drawer.addEventListener("click", event => {
                if (event.target === drawer || event.target.closest(".cart-close")) drawer.classList.remove("open");
            });
            drawer.querySelector(".checkout-button").addEventListener("click", checkout);
        }

        const items = readCart();
        const container = drawer.querySelector(".cart-items");
        container.innerHTML = items.length
            ? items.map(item => `
                <div class="cart-item">
                    <span>${item.name}</span>
                    <strong>Rs ${item.price} x ${item.quantity}</strong>
                    <button data-remove="${item.product_id}" aria-label="Remove ${item.name}">&times;</button>
                </div>`).join("")
            : "<p>Your basket is empty.</p>";
        container.querySelectorAll("[data-remove]").forEach(button => {
            button.addEventListener("click", () => {
                writeCart(readCart().filter(item => item.product_id !== Number(button.dataset.remove)));
                openCart();
            });
        });
        drawer.querySelector(".cart-total").textContent = items.length
            ? `Total: Rs ${items.reduce((sum, item) => sum + Number(item.price) * item.quantity, 0).toFixed(2)}`
            : "";
        drawer.classList.add("open");
    }

    window.addProductToCart = function (productId, product = null) {
        const items = readCart();
        const existing = items.find(item => item.product_id === Number(productId));
        if (existing) {
            existing.quantity += 1;
        } else if (product) {
            items.push({ ...product, product_id: Number(productId), quantity: 1 });
        } else {
            const button = document.querySelector(`[data-product-id="${productId}"]`);
            const card = button?.closest(".product-card");
            items.push({
                product_id: Number(productId),
                name: card?.querySelector("h3")?.textContent || "Product",
                price: card?.querySelector(".price")?.textContent.replace(/[^\d.]/g, "") || 0,
                quantity: 1
            });
        }
        writeCart(items);
        openCart();
    };

    async function checkout() {
        const items = readCart();
        const message = document.querySelector(".cart-message");
        if (!items.length) return;
        const response = await fetch(window.routes.checkout, {
            method: "POST",
            headers: { "Accept": "application/json", "Content-Type": "application/json", "X-CSRF-TOKEN": token },
            body: JSON.stringify({ items: items.map(item => ({ product_id: item.product_id, quantity: item.quantity })) })
        });
        if (response.status === 401) {
            window.location.href = "/login/buyer";
            return;
        }
        const data = await response.json();
        if (response.ok) {
            localStorage.removeItem(storageKey);
            updateCount([]);
            message.textContent = "Order placed successfully.";
            openCart();
        } else {
            message.textContent = data.message || "We could not place the order.";
        }
    }

    document.addEventListener("click", event => {
        if (event.target.closest(".cart-link")) {
            event.preventDefault();
            openCart();
        }
    });
    updateCount();
})();
