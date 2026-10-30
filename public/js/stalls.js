const stallSearchInput = document.querySelector(".stall-search");

async function loadStalls(searchTerm = "") {
    try {
        let apiUrl = window.routes.buyerStalls;
        if (searchTerm) {
            apiUrl += `?search=${encodeURIComponent(searchTerm)}`;
        }

        const res = await fetch(apiUrl, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) throw new Error("Network response was not ok");

        const response = await res.json();
        const grid = document.getElementById("stall-grid");
        grid.innerHTML = "";

        if (response.status === "success") {
            const stalls = response.data;

            stalls.forEach(stall => {
                const card = document.createElement("div");
                card.className = "stall-card";
                const image = stall.image_path
                    ? `/storage/${stall.image_path}`
                    : "/images/hero.png";
                card.innerHTML = `
                    <img src="${image}" alt="${stall.stall_name}">
                    <h3>${stall.stall_name}</h3>
                    <p>Owner: ${stall.owner_name}</p>
                    <p>${stall.description}</p>
                    <a class="view-products" href="/shop?stall=${stall.stall_id}">View Products</a>
                `;
                grid.appendChild(card);
            });
        } else {
            console.error("Error fetching stalls:", response.message);
        }
    } catch (err) {
        console.error(err);
    }
}

loadStalls();

stallSearchInput.addEventListener("input", (e) => {
    const searchTerm = e.target.value.trim();
    loadStalls(searchTerm);
});
