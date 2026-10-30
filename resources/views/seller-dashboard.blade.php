<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Seller Dashboard | Green Basket</title>
  <link rel="stylesheet" href="{{ asset('css/seller.css') }}" />
</head>
<body>

<header>
  <h1>Green Basket</h1>
  <nav>
    <a href="{{ route('seller.dashboard') }}">Dashboard</a>
    <a href="#" class="products-btn">Products</a>
    <a href="#">Orders</a>
    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
      @csrf
      <button type="submit" class="link-btn">Logout</button>
    </form>

  </nav>
</header>

<main class="container">

  <div id="dashboard-content">
  <section class="welcome">
    <h2 id="welcome-message"></h2>
    <p>Here is what's happening with your stall today.</p>
  </section>

  <section class="cards">
    <div class="card">
      <h3>My Stall</h3>
      <p><strong>Name:</strong> <span id="stall-name"></span></p>
      <p><strong>Location:</strong> <span id="stall-location"></span></p>
      <span class="status" id="stall-status">Active</span>
    </div>

    <div class="card">
      <h3>Total Products</h3>
      <p class="big" id="total-products"></p>
    </div>

    <div class="card">
      <h3>Total Orders</h3>
      <p class="big" id="total-orders"></p>
    </div>

    <div class="card">
      <h3>Low Stock Alerts</h3>
      <p class="big" id="low-stock"></p>
    </div>
  </section>

  <section class="actions">
    <h3>Quick Actions</h3>
    <div class="action-buttons">
      <a href="{{ route('seller.products.create') }}">Add Product</a>
      <a href="#" class="secondary products-btn">Manage Products</a>
      <a href="#" class="secondary">View Orders</a>
    </div>
  </section>

  <section>
    <h3 style="margin-bottom:1rem">Recent Orders</h3>
    <table>
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Status</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody id="recent-orders-body">
      </tbody>
    </table>
  </section>
  </div>

  <div id="products-content" style="display: none;">
      <h3>My Products</h3>
      <table>
          <thead>
              <tr>
                  <th>Name</th>
                  <th>Price</th>
                  <th>Stock</th>
                  <th>Category</th>
                  <th>Image</th>
                  <th>Actions</th>
              </tr>
          </thead>
          <tbody id="products-body">
          </tbody>
      </table>
  </div>


</main>

<footer>
  © 2025 Green Basket — Seller Panel
</footer>
<script>
window.routes = {
    sellerStats: "{{ route('api.seller.stats') }}",
    sellerProducts: "{{ route('api.seller.products') }}",
    sellerOrders: "/seller/orders"
};
</script>
<script src="{{ asset('js/dashboard.js') }}"></script>

</body>
</html>
