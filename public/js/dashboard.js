const apiUrl = window.routes.sellerStats;
console.log("API URL:", apiUrl);

async function fetchDashboardData(){
    try {
        const response = await fetch(apiUrl, { 
            headers: { 
                'Accept': 'application/json',
                'credentials': 'include' 
            } });
        if (!response.ok) throw new Error('Network response was not ok');
        const data = await response.json();

        document.getElementById('welcome-message').textContent = "Welcome back, " + 
                                                                        data.seller.full_name.split(' ')
                                                                        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                                                                        .join(' ');;
        document.getElementById('stall-name').textContent = data.stall.stall_name;
        document.getElementById('stall-location').textContent = data.stall.location;
        // document.getElementById('stall-status').textContent = data.stall.status;

        document.getElementById('total-products').textContent = data.stats.total_products;
        document.getElementById('total-orders').textContent = data.stats.total_orders;
        document.getElementById('low-stock').textContent = data.stats.low_stock;

        const tbody = document.getElementById('recent-orders-body');
        tbody.innerHTML = '';
        data.recent_orders.forEach(order => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>#${order.order_id}</td>
                <td>${order.customer_name}</td>
                <td>${order.status}</td>
                <td>Rs ${order.total}</td>
            `;
            tbody.appendChild(tr);
        });

    } catch (error) {
        console.error('Error fetching dashboard data:', error);
    }
}

async function showProducts() {
    document.getElementById('dashboard-content').style.display = 'none';
    document.getElementById('products-content').style.display = 'block';

    const productApiUrl = window.routes.sellerProducts;
    try {
        const response = await fetch(productApiUrl, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) throw new Error('Network response was not ok');
        const data = await response.json();

        const tbody = document.getElementById('products-body');
        tbody.innerHTML = '';
        data.products.forEach(p => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${p.name}</td>
                <td>Rs ${p.price} / ${p.unit}</td>
                <td>${p.stock} ${p.unit}</td> 
                <td>${p.category}</td>
                <td>${p.image_path ? `<img src="/storage/${p.image_path}" width="50" />` : ''}</td>
                <td><button class="delete-product" data-id="${p.product_id}">Delete</button></td>
            `;
            tbody.appendChild(tr);
        });
        tbody.querySelectorAll('.delete-product').forEach(button => {
            button.addEventListener('click', async () => {
                if (!confirm('Delete this product?')) return;
                await fetch(`/seller/products/${button.dataset.id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' }
                });
                showProducts();
            });
        });
    } catch (err) {
        console.error('Error fetching products:', err);
    }
}

document.querySelectorAll('.products-btn').forEach(btn => {
    btn.addEventListener('click', showProducts);
});


fetchDashboardData();
setInterval(fetchDashboardData, 30000);