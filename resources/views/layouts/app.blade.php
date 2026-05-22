<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archive 99 — Маркетплейс винтажной одежды и редких кроссовок</title>
    <meta name="description" content="Платформа для продажи архивной и коллекционной одежды, винтажного стритвира и редких кроссовок">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #FFFFFF;
            color: #0A0A0A;
        }
        
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .header {
            position: sticky;
            top: 0;
            background: white;
            border-bottom: 1px solid #EAEAEA;
            padding: 16px 0;
            z-index: 100;
        }
        
        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 24px;
            text-decoration: none;
            color: #0A0A0A;
            letter-spacing: -0.5px;
        }
        
        .nav-links {
            display: flex;
            gap: 32px;
            align-items: center;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #2B2B2B;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .nav-links a:hover {
            color: #C8312B;
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid #0A0A0A;
            padding: 8px 20px;
            border-radius: 0;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-outline:hover {
            background: #0A0A0A;
            color: white;
        }
        
        .btn-primary {
            background: #0A0A0A;
            color: white;
            border: none;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        
        .btn-primary:hover {
            opacity: 0.8;
        }
        
        .cart-badge {
            position: relative;
        }
        
        .badge-count {
            position: absolute;
            top: -8px;
            right: -12px;
            background: #C8312B;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 50%;
        }

        .hero {
            padding: 80px 0;
            text-align: center;
            background: #F5F5F5;
        }
        
        .hero h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        
        .hero p {
            font-size: 18px;
            color: #5A5A5A;
            max-width: 600px;
            margin: 0 auto 32px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 32px;
            padding: 48px 0;
        }
        
        .product-card {
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s;
        }
        
        .product-card:hover {
            transform: translateY(-4px);
        }
        
        .product-image {
            aspect-ratio: 1 / 1;
            background: #F5F5F5;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-brand {
            font-size: 12px;
            color: #8A8A8A;
            letter-spacing: 1px;
            margin-top: 12px;
        }
        
        .product-name {
            font-weight: 600;
            font-size: 16px;
            margin: 4px 0;
        }
        
        .product-price {
            font-weight: 700;
            font-size: 18px;
            margin-top: 8px;
        }
        
        /* Footer */
        .footer {
            border-top: 1px solid #EAEAEA;
            padding: 48px 0;
            margin-top: 64px;
            text-align: center;
            color: #8A8A8A;
            font-size: 14px;
        }
        
        /* Mobile */
        @media (max-width: 768px) {
            .container {
                padding: 0 16px;
            }
            
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }
            
            .nav-links {
                gap: 16px;
            }
            
            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container header-inner">
            <a href="/" class="logo">ARCHIVE 99</a>
            <div class="nav-links">
                <a href="/catalog">КАТАЛОГ</a>
                @auth
    @if(auth()->user()->role_id == 2 || auth()->user()->role_id == 3)
        <a href="/my-products">МОИ ТОВАРЫ</a>
    @endif
    @if(auth()->user()->role_id == 3)
        <a href="/admin/products">АДМИНКА</a>
        <a href="/admin/seller-requests">ЗАЯВКИ</a>
    @endif
    <a href="/cart" class="cart-badge">
        КОРЗИНА
        @php
            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
        @endphp
        @if($cartCount > 0)
            <span class="badge-count">{{ $cartCount }}</span>
        @endif
    </a>
    <a href="/profile">ПРОФИЛЬ</a>
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" style="background: none; border: none; color: #C8312B; cursor: pointer;">ВЫЙТИ</button>
    </form>
@else
    <a href="/login">ВХОД</a>
    <a href="/register" class="btn-outline">РЕГИСТРАЦИЯ</a>
@endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>© 2026 ARCHIVE 99 — Маркетплейс архивной и коллекционной одежды</p>
        </div>
    </footer>
</body>
</html>