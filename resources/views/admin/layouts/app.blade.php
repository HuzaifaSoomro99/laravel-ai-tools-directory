<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #111827;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 15px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            padding: 10px 12px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: #fff;
        }

        .sidebar h4 {
            color: #fff;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .main-content {
            margin-left: 260px;
            padding: 20px;
        }

        .topbar {
            background: #fff;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logout-btn {
            background: #ef4444;
            border: none;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>

</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h4>Admin Panel</h4>

        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('settings.index') }}">⚙ Settings</a>
        <a href="{{ route('menus.index') }}">📌 Menus</a>
        <a href="{{ route('categories.index') }}">📂 Categories</a>
        <a href="{{ route('tools.index') }}">🛠 Tools</a>
        <a href="{{ route('tags.index') }}">🏷 Tags</a>
        <a href="{{ route('pages.index') }}">📄 Pages</a>
        <a href="{{ route('blog-posts.index') }}">📝 Blog Posts</a>
        <a href="{{ route('contacts.index') }}">📩 Contacts</a>
        <a href="{{ route('cta.index') }}">💡 CTA</a>

    </div>

    <!-- MAIN -->
    <div class="main-content">

        <!-- TOP BAR -->
        <div class="topbar">

            <h5 class="mb-0">Dashboard</h5>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-btn">Logout</button>
            </form>

        </div>

        <!-- PAGE CONTENT -->
        @yield('content')

    </div>

    <footer class="text-center mt-4 text-muted">
        Admin Panel © {{ date('Y') }}
    </footer>

</body>
</html>