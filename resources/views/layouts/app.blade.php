<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS Makanan')</title>

    <!-- Murni CSS Biasa (Tanpa Framework Bootstrap) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>

    <!-- Header & Menu Navigasi Biasa -->
    <header class="navbar">
        <div class="nav-container">
            <a class="nav-brand" href="{{ Auth::check() && Auth::user()->isAdmin() ? route('dashboard') : route('pos.index') }}">
                POS Makanan
            </a>

            <ul class="nav-menu">
                @if(Auth::check() && Auth::user()->isAdmin())
                    <li><a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                @endif
                @if(Auth::check() && Auth::user()->isKasir())
                    <li>
                        <a class="{{ request()->routeIs('pos.*') ? 'active' : '' }}"
                        href="{{ route('pos.index') }}">
                            Kasir
                        </a>
                    </li>
                @endif

                @if(Auth::check() && (Auth::user()->isKasir() || Auth::user()->isAdmin()))
                    <li>
                        <a class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}"
                        href="{{ route('transactions.index') }}">
                            Transaksi
                        </a>
                    </li>
                @endif
                
                @if(Auth::check() && Auth::user()->isAdmin())
                    <li><a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Produk</a></li>
                    <li><a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a></li>
                    <li><a class="{{ request()->routeIs('stock.index') ? 'active' : '' }}" href="{{ route('stock.index') }}">Stok</a></li>
                    <li><a class="{{ request()->routeIs('stock.in*') ? 'active' : '' }}" href="{{ route('stock.in') }}">Barang Masuk</a></li>
                    <li><a class="{{ request()->routeIs('stock.history') ? 'active' : '' }}" href="{{ route('stock.history') }}">Riwayat Stok</a></li>
                    <li><a class="{{ request()->routeIs('reports.daily') ? 'active' : '' }}" href="{{ route('reports.daily') }}">Rekap Harian</a></li>
                    <li><a class="{{ request()->routeIs('reports.monthly') ? 'active' : '' }}" href="{{ route('reports.monthly') }}">Rekap Bulanan</a></li>
                    <li><a class="{{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">User</a></li>
                @endif
            </ul>

            <div class="user-info">
                <span>User: <strong>{{ Auth::user()->name ?? 'User' }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="container">
        <!-- Notifikasi Sederhana -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- <footer style="text-align: center; padding: 20px 0; color: #888888; font-size: 12px; border-top: 1px solid #e0e0e0; margin-top: 40px;">
        Aplikasi Web POS Bisnis Makanan &copy; {{ date('Y') }}
    </footer> -->

    @stack('scripts')
</body>
</html>
