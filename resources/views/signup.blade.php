<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up | The Green Basket</title>
  <link rel="stylesheet" href="..\css\signup.css">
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
      <a href="{{ route('login', ['role' => 'buyer']) }}"><button>Login</button></a>
      <a href="{{ route('signup') }}"><button>Sign Up</button></a>
    </div>
  </header>

  <main class="auth-section">
    <div class="auth-container">
      <h2>Create an Account</h2>
      <form action="{{route('submit')}}" method="POST">
        @csrf

        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="full_name" placeholder="Enter your full name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Create a password" required>

        <label for="confirm">Confirm Password</label>
        <input type="password" id="confirm" name="password_confirmation" placeholder="Re-enter your password" required>

        <label for="role">Sign up as</label>
        <select id="role" name="role" required>
          <option value="">Select Role</option>
          <option value="buyer">Buyer</option>
          <option value="seller">Seller</option>
        </select>

        <button type="submit">Sign Up</button>
      </form>

      <p>Already have an account? <a href="login.html">Login here</a></p>
    </div>
  </main>

  <footer class="footer">
    © 2025 The Green Basket — All rights reserved.
  </footer>
</body>
</html>
