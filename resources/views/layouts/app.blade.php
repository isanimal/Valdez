<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Valdez Cosmetics' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/">Valdez</a>
        <nav class="nav">
            <a href="/products">Products</a>
            <a href="/blog">Blog</a>
            @auth
                <a href="/cart">Cart</a>
                <a href="/orders">Orders</a>
                @if(auth()->user()->isSeller())
                    <a href="/seller">Seller</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="/admin">Admin</a>
                @endif
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="link-button">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
                <a class="button button-dark" href="/register">Register</a>
            @endauth
        </nav>
    </header>

    @if(session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="notice notice-error">
            {{ $errors->first() }}
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div>
            <strong>Valdez Cosmetics</strong>
            <p>Daily skin care, curated for simple routines.</p>
        </div>
        <div class="footer-links">
            <a href="/products">Shop</a>
            <a href="/blog">Journal</a>
            <a href="/seller">Seller Center</a>
        </div>
    </footer>
</body>
</html>
