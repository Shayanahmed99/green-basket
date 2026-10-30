<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Shop</title>
    <link rel="stylesheet" href="..\css\home.css">
    <link rel="stylesheet" href="..\css\shop.css">
</head>
<body>
    <header class="navbar">
    <a href="{{route('index')}}" class="logo-redirect">
      <div class="logo-section">
        <img src="..\images\logo.jpg" alt="The Green Basket Logo" class="logo" />
        <h1 class="site-name">The Green Basket</h1>
      </div>
    </a>

    <nav class="nav-links">
      <a href="{{route('index')}}">Home</a>
      <a href="{{route('shop')}}">Shop</a>
      <a href="{{route('stalls')}}">Stalls</a>
      <a href="#" class="cart-link">My Cart (<span class="cart-count">0</span>)</a>
      <a href="{{route('index')}}#about">About Us</a>
      <a href="{{route('index')}}#contact">Contact</a>
    </nav>

    <div class="auth-buttons">
      @guest
        <div class="login-dropdown">
          <button class="login-btn nav-action-btn">Login ▼</button>
          <div class="dropdown-content">
            <a href="{{ route('login', ['role' => 'buyer']) }}">Buyer Login</a>
            <a href="{{ route('login', ['role' => 'seller']) }}">Seller Login</a>
          </div>
        </div>

        <a href="{{ route('signup') }}">
          <button class="signup-btn">Sign Up</button>
        </a>
      @endguest


      @auth
        <div class="login-dropdown">
            <button class="login-btn">
                Hi, {{ ucfirst(explode(' ', auth()->user()->full_name)[0]) }} ▼
            </button>

          <div class="dropdown-content">
            @if(auth()->user()->role === 'buyer')
              <a href="{{ route('shop') }}">Shop</a>
            @endif

            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
              @csrf
              <button type="submit">Logout</button>
            </form>
          </div>
        </div>
      @endauth
    </div>
  </header>

  <main class="shop-container">

        <aside class="sidebar">
            <h3>Filters</h3>

            <div class="filter-section">
                <h4>Categories</h4>
                <ul>
                    <li><label><input type="checkbox" value="fruits"> Fruits</label></li>
                    <li><label><input type="checkbox" value="vegetables"> Vegetables</label></li>
                    <li><label><input type="checkbox" value="dairy"> Dairy</label></li>
                    <li><label><input type="checkbox" value="grains"> Grains</label></li>
                </ul>
            </div>

            <div class="filter-section">
                <h4>Price</h4>
                <input type="range" min="0" max="2000" value="500">
                <span id="priceValue">500</span> PKR
            </div>

            <div class="filter-section">
                <h4>Sort By</h4>
                <select>
                    <option value="">Relevance</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                </select>
            </div>
        </aside>


        <section class="shop-content">

            <div class="shop-topbar">
                <input type="text" placeholder="Search products" class="shop-search">
            </div>


            <div class="product-grid" id = "productGrid"> </div>

            <div class="pagination">
                <button>&laquo;</button>
                <button class="active">1</button>
                <button>2</button>
                <button>3</button>
                <button>&raquo;</button>
            </div>

</section>

    </main>
    <script>
      window.routes = {
        buyerProducts: "{{ route('api.buyer.products') }}",
        checkout: "/buyer/checkout"
    };
    </script>
    <script src="{{ asset('js/cart.js') }}"></script>
    <script src="{{ asset('js\products.js') }}"></script>
</body>
</html>