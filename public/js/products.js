const productGrid = document.getElementById("productGrid");
const categoryCheckboxes = document.querySelectorAll(".filter-section input[type='checkbox']");
const searchInput = document.querySelector(".shop-search");
const priceSlider = document.querySelector(".filter-section input[type='range']");
const priceValue = document.getElementById("priceValue");
const sortSelect = document.querySelector(".filter-section select");

async function fetchProducts(){

    let categories = [];
    categoryCheckboxes.forEach(cb => { 
      if (cb.checked) 
        categories.push(cb.parentElement.textContent.trim().toLowerCase()); 
      });
    
    const params = new URLSearchParams();
    if (categories.length > 0) 
      params.append('category', categories.join(','));
    if (searchInput.value) 
      params.append('search', searchInput.value);
    if (priceSlider.value) 
      params.append('max_price', priceSlider.value);
    if (sortSelect.value) 
      params.append('sort', sortSelect.value);

    const apiUrl = window.routes.buyerProducts + '?' + params.toString();

    try {
        const res = await fetch(apiUrl);
        const response = await res.json();

        if (response.status === "success"){
            const products = response.data;
            productGrid.innerHTML = "";

            products.forEach(product => {
                const card = document.createElement("div");
                card.className = "product-card";
                card.innerHTML = `
                    <img src="/storage/${product.image_path}" alt="${product.name}">
                    <h3>${product.name}</h3>
                    <h5>From: ${product.stall_name}</h5>
                    <p class="price">Rs ${product.price} / ${product.unit}</p>
                    <button class="add-to-cart">Add to Cart</button>
                `;
                productGrid.appendChild(card);
            });
        }
    } 
    catch (err){
        console.error("Error fetching products:", err);
    }
}

categoryCheckboxes.forEach(cb => cb.addEventListener('change', fetchProducts));
searchInput.addEventListener('input', fetchProducts);
priceSlider.addEventListener('change', () => {
  priceValue.textContent = priceSlider.value;
  fetchProducts()});
sortSelect.addEventListener('change', fetchProducts);

fetchProducts();

setInterval(loadStalls, 30000);