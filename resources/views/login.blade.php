<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>{{ ucfirst($role) }} Login | The Green Basket</title>

  <link rel="stylesheet" href="../css/login.css">
</head>

<body>

  <header class="navbar">
    <div class="logo-section">
      <img src="../images/logo.jpg" alt="The Green Basket Logo" />
      <h1 class="site-name">The Green Basket</h1>
    </div>

    <nav class="nav-links">
      <a href="{{route('index')}}">Home</a>
      <a href="{{route('shop')}}">Shop</a>
      <a href="{{ route('login', ['role' => 'seller']) }}">Sell</a>
      <a href="#">Cart</a>
    </nav>

    <div class="auth-buttons">
      <a href="{{ route('login', ['role' => $role]) }}"><button>Login</button></a>
      <a href="{{ route('signup') }}"><button>Sign Up</button></a>
    </div>
  </header>


  <main class="auth-section">
    <div class="auth-container">

      <h2>{{ ucfirst($role) }} Login</h2>

      <form action="{{ route('login.submit') }}" method="POST">
        @csrf    

        <input type="hidden" name="role" value="{{ $role }}">

        <label for="email">Email</label>
        <input
          type="email"
          id="email"
          name="email"
          placeholder="Enter your email"
          required
        >

        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Enter your password"
          required
        >

        <button type="submit">Login</button>
      </form>

      <p>
        Don't have an account?
        <a href="{{ route('signup') }}">Sign up here</a>
      </p>

    </div>
  </main>


  <footer class="footer">
    2025 The Green Basket — All rights reserved.
  </footer>

</body>
</html>
