<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard | The Green Basket</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <header class="navbar">
        <a href="{{ route('index')}}" class="logo-redirect">
            <div class="logo-section">
                <img src="{{ asset('images/logo.jpg') }}" alt="Green Basket Logo" class="logo" />
                <h1 class="site-name">Green Basket Admin</h1>
            </div>
        </a>

        <nav class="nav-links">
            <a href="#" class="active">Dashboard</a>
            <a href="#">All Stalls</a>
            <a href="#">Users</a>
        </nav>

        <div class="auth-buttons">
            <span>Welcome, Mr. Shayan</span>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </header>

    <main class="admin-container">
        <section class="cards">
            <div class="card">
                <h3>Total Stalls</h3>
                <p class="big" id="total-stalls"></p>
            </div>
            <div class="card">
                <h3>Pending Approvals</h3>
                <p class="big" id = "pending-stalls"></p>
            </div>
            <div class="card">
                <h3>Total Products</h3>
                <p class="big" id = "total-products"></p>
            </div>
            <div class="card">
                <h3>Total Users</h3>
                <p class="big" id = "total-users"></p>
            </div>
        </section>

        <section class="pending-stalls">
            <h2>Pending Stall Approvals</h2>
            <table>
                <thead>
                    <tr>
                        <th>Stall Name</th>
                        <th>Owner</th>
                        <th>Category</th>
                        <th>Submitted On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="pending-stalls-tbody"></tbody>
            </table>
        </section>

        <section class="recent-activities">
            <h2>Recent Activities</h2>
            <ul id="recent-activities"></ul>
        </section>
    </main>

    <footer class="footer">
        <p>© 2025 The Green Basket. All rights reserved.</p>
    </footer>
    <script>
        window.routes = {
            adminStats: "/admin/stats",
            pendingStalls: "/admin/stalls/pending",
            activities: "/admin/activities"
        };
    </script>
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
