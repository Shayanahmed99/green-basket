<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Stalls</title>
    <link rel="stylesheet" href="..\css\home.css">
    <link rel="stylesheet" href="..\css\stalls.css">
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
      <a href="#">My Cart</a>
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

  <main class="stalls-container">

        <h2 class="page-title">Our Stalls</h2>

        <div class="stall-search-bar">
            <input type="text" placeholder="Search stalls…" class="stall-search">
        </div>

        <div id="stall-grid"></div>

    </main>
  <script>
      window.routes = {
          buyerStalls: "{{ route('api.buyer.stalls') }}"
      };
  </script>
    <script src="{{ asset('js\stalls.js') }}"></script>
</body>
</html>