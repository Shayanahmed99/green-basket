fetch(window.routes.buyerProducts)
  .then(res => res.json())
  .then(response => {
    if(response.status === "success") {
      const products = response.data;

      const featuredProducts = getLatestProducts(products, 5);

      displayFeaturedProducts(featuredProducts);
    } else {
      console.error("Error fetching products:", response.message);
    }
  })
  .catch(err => console.error(err));

function getLatestProducts(products, n) {
  const sorted = products.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
  return sorted.slice(0, n);
}

function displayFeaturedProducts(products) {
  const grid = document.querySelector('.product-grid');
  grid.innerHTML = '';

  products.forEach(product => {
    const card = document.createElement('div');
    card.className = 'product-card';
    const image = product.image_path
      ? `/storage/${product.image_path}`
      : '/images/hero.png';
    card.innerHTML = `
  <img src="${image}" alt="${product.name}">
  <h3>${product.name}</h3>
  <p>From: ${product.stall_name ?? 'Unknown Stall'}</p>
  <p class="price">Rs ${product.price} / ${product.unit ?? 'unit'}</p>
  <button class="add-to-cart" data-product-id="${product.id}">Add to Cart</button>
    `;
    grid.appendChild(card);
    card.querySelector('.add-to-cart').addEventListener('click', () => {
  if (window.addProductToCart) window.addProductToCart(product.id);
    });
  });
}

fetch(window.routes.topStalls)
  .then(res => res.json())
  .then(response => {
    if(response.status === "success") {
      const stalls = response.data;
      const stallsList = document.querySelector('.stalls-list');
      stallsList.innerHTML = '';

      stalls.forEach(stall => {
        const div = document.createElement('div');
        div.className = 'stall-card';
        div.textContent = `${stall.stall_name} (${stall.products_count} products)`;
        stallsList.appendChild(div);
      });
    } else {
      console.error("Error fetching top stalls:", response.message);
    }
  })
  .catch(err => console.error(err));
