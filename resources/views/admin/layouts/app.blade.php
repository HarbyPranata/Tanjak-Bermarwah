<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | Tanjak Bermarwah</title>

    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>

<body class="admin-body">

<div class="admin-layout">

    <aside class="admin-sidebar">

        <a href="{{ route('admin.dashboard') }}" class="admin-brand">

            <span class="admin-logo">T</span>

            <span>
                <strong>TANJAK BERMARWAH</strong>
                <small>ADMIN PANEL</small>
            </span>

        </a>


        <div class="sidebar-menu">

            <small class="sidebar-label">MENU UTAMA</small>

            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <span>▦</span> Dashboard

            </a>


            {{-- PRODUK --}}
            <a href="{{ route('admin.products.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                <span>▣</span> Produk

            </a>


            {{-- PESANAN --}}
            <a href="{{ route('admin.orders.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

                <span>▤</span> Pesanan

            </a>


            <small class="sidebar-label">LAINNYA</small>


            {{-- WEBSITE CUSTOMER --}}
            <a href="{{ route('home') }}"
               class="sidebar-link"
               target="_blank">

                <span>◇</span> Website Customer

            </a>

        </div>


        {{-- LOGOUT --}}
        <div class="sidebar-bottom">

            <form action="{{ route('admin.logout') }}" method="POST">

                @csrf

                <button type="submit" class="sidebar-logout">
                    ↪ Logout
                </button>

            </form>

        </div>

    </aside>


    <div class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <span>Administrator Panel</span>

            <span>
                Halo, {{ auth()->user()->name }}
            </span>

        </header>


        {{-- CONTENT --}}
        <main class="admin-content">

            @yield('content')

        </main>


        {{-- FOOTER --}}
        <footer class="admin-footer">

            © 2026 Tanjak Bermarwah.

        </footer>

    </div>

</div>

</body>
</html>