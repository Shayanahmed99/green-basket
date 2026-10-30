<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register Stall | Green Basket</title>
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
</head>
<body>

<header class="header">
  <h1>Green Basket</h1>
  <nav>
    <a href="seller-dashboard.html">Dashboard</a>
    <a href="register-stall.html">My Stall</a>
    <a href="add-product.html">Add Product</a>
  </nav>
</header>

<main class="form-container">
  <h2>Register Your Stall</h2>

  <form action = "{{ route('store-stall') }}" method = "POST">
    @csrf

    <label>Stall Name</label>
    <input type="text" name="stall_name" placeholder="e.g. Ali Organic Farm" required />

    <label>Description</label>
    <textarea placeholder="Describe your farm and products..." name="description"required></textarea>

    <label>Location</label>
    <input type="text" name="location" placeholder="City / Region" required />

    <button type="submit">Register Stall</button>
  </form>
</main>

</body>
</html>
