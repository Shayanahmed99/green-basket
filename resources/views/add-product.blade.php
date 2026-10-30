<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Product | Green Basket</title>
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
</head>
<body>

<header class="header">
  <h1>Green Basket</h1>
  <nav>
    <a href="#">Dashboard</a>
    <a href="#">My Stall</a>
    <a href="#">Add Product</a>
  </nav>
</header>

<main class="form-container">
  <h2>Add Organic Product</h2>

  <form action ="{{ route('seller.products.store') }}" method = "POST" enctype="multipart/form-data">
    @csrf

    <label>Product Name</label>
    <input type="text" name="name" required />

    <label>Price (PKR)</label>
    <input type="number" name="price" required />

    <label>Stock Quantity</label>
    <input type="number" name="stock" required />

    <label for="unit">Unit</label>
    <select name="unit" id="unit" required>
        <option value="piece" selected>Piece</option>
        <option value="kg">Kg</option>
        <option value="liter">Liter</option>
        <option value="bottle">Bottle</option>
    </select>


    <label>Description</label>
    <textarea name = "description" required></textarea>

    <label>Category</label>
    <select name="category">
      <option value="vegetables">Vegetables</option>
      <option value="fruits">Fruits</option>
      <option value="grains">Grains</option>
      <option value="dairy">Dairy</option>
      <option value="herbs">Herbs</option>
      <option value="honey">Honey</option>
    </select>

    <label>Product Image</label>
    <input type="file" name = "image" accept="image/*" />

    <button type="submit">Add Product</button>
  </form>
</main>

</body>
</html>
