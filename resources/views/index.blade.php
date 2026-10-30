<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Home - The Green Basket</title>
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

  <header class="navbar">
    <a href="{{ route('index')}}" class="logo-redirect">
      <div class="logo-section">
        <img src="images\logo.jpg" alt="The Green Basket Logo" class="logo" />
        <h1 class="site-name">The Green Basket</h1>
      </div>
    </a>

    <nav class="nav-links">
      <a href="{{ route('index')}}">Home</a>
      <a href="{{ route('shop')}}">Shop</a>
      <a href="{{ route('stalls')}}">Stalls</a>
      <a href="#" class="cart-link">My Cart (<span class="cart-count">0</span>)</a>
      <a href="#about">About Us</a>
      <a href="#contact">Contact</a>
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

  <section class="hero">
    <div class="hero-content">
      <h2>Connecting Local Sellers with Buyers, Fresh and Sustainable</h2>
      <p>Buy directly from trusted local farmers or open your own digital stall today!</p>
      <div class="hero-buttons">
        <a href="{{ route('shop')}}" class="btn shop-btn">Shop Now</a>
        <a href="{{ route('login', ['role' => 'seller']) }}" class="btn sell-btn">Sell Now</a>
      </div>
    </div>
  </section>

  <main class="main-content">
    <section class="featured">
      <h2>Featured Products</h2>
      <div class="product-grid"></div>
    </section>

    <aside class="stalls-bar">
      <h3>Top Stalls</h3>
      <div class="stalls-list"></div>
    </aside>

    <section class="benefits">
      <h2>Why Choose The Green Basket?</h2>
      <div class="benefit-grid">
        <div class="benefit-card">
          <h4>Fresh & Local</h4>
          <p>Quality products sourced directly from local markets and producers.</p>
        </div>
        <div class="benefit-card">
          <h4>Support Local Businesses</h4>
          <p>Every purchase helps small producers and artisans grow sustainably.</p>
        </div>
        <div class="benefit-card">
          <h4>Convenient Delivery</h4>
          <p>Fresh and local goods delivered quickly and easily to your doorstep.</p>
        </div>
      </div>
    </section>

  </main>

  <footer class="footer">
    <div class="footer-content">
      <div class="footer-about" id="about">
        <h4>About The Green Basket</h4>
        <p>Your trusted digital marketplace, connecting you to fresh, local goods and supporting small producers.</p>
      </div>

      <div class="footer-links">
        <h4>Quick Links</h4>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
        <a href="{{ route('shop') }}">Shop</a>
      </div>

      <div class="footer-contact" id="contact">
        <h4>Contact Us</h4>
        <p>Email: shayanahmedmalik99@gmail.com</p>
        <p>Phone: 00000000000</p>
      </div>
    </div>
    <p class="footer-bottom">© 2025 The Green Basket. All rights reserved.</p>
  </footer>

  <script>
      window.routes = {
          buyerProducts: "{{ route('api.buyer.products') }}",
          topStalls: "{{ route('api.buyer.top-stalls') }}",
          checkout: "/buyer/checkout"
      };
  </script>
    <script src="{{ asset('js/cart.js') }}"></script>
    <script src="{{ asset('js\index.js') }}"></script>
</body>
</html>
