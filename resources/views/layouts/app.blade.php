<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','KLE | Ürün Yönetimi')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>


<body>


    <header class="site-header">
        <nav class="navbar container" aria-label="Ana menü">
            <a href="{{ route('products.index') }}" class="logo">KLE</a>

            <div class="nav-links">
                @auth
                    
                    <a href="{{ route('products.index') }}">Ürünler</a>
                    <a href="{{ route('products.create') }}">Ürün Ekle</a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Çıkış Yap</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}">Giriş Yap</a>
                    <a href="{{ route('register') }}">Kayıt Ol</a>
                @endguest
            </div>
        </nav>
    </header>

    <main class="container site-main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <p>KLE Ürün Yönetim Sistemi</p>
    </footer>


    
</body>
</html>