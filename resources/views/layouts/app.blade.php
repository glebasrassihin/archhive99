<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Archive 99 — Маркетплейс винтажной одежды и редких кроссовок</title>
    <meta name="description" content="Платформа для продажи архивной и коллекционной одежды, винтажного стритвира и редких кроссовок">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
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
        
        .burger-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            z-index: 101;
        }
        
        .burger-btn span {
            display: block;
            width: 25px;
            height: 3px;
            background: #0A0A0A;
            margin: 5px 0;
            transition: 0.3s;
        }
        
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 99;
            display: none;
        }
        
        .overlay.active {
            display: block;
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
        
        .nav-links button {
            background: none;
            border: none;
            color: #C8312B;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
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

        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 18px;
            transition: transform 0.2s;
        }

        .notification-bell:hover {
            transform: scale(1.1);
        }

        .notification-count {
            position: absolute;
            top: -8px;
            right: -12px;
            background: #C8312B;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold;
        }

        #notificationsModal {
            border-radius: 12px;
        }

        #notificationsModal::-webkit-scrollbar {
            width: 6px;
        }

        #notificationsModal::-webkit-scrollbar-track {
            background: #F5F5F5;
            border-radius: 3px;
        }

        #notificationsModal::-webkit-scrollbar-thumb {
            background: #C8312B;
            border-radius: 3px;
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
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary:hover {
            opacity: 0.8;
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
            grid-template-columns: repeat(4, 1fr);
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
            border-radius: 8px;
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
        
        .footer {
            border-top: 1px solid #EAEAEA;
            padding: 48px 0;
            margin-top: 64px;
            text-align: center;
            color: #8A8A8A;
            font-size: 14px;
        }
        
        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .cart-table th, .cart-table td {
            padding: 12px 8px;
            text-align: left;
            border-bottom: 1px solid #EAEAEA;
        }
        
        .tabs {
            display: flex;
            gap: 8px;
            border-bottom: 1px solid #EAEAEA;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        
        .tab {
            padding: 12px 20px;
            text-decoration: none;
            color: #2B2B2B;
        }
        
        .tab.active {
            color: #C8312B;
            border-bottom: 2px solid #C8312B;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0 16px;
            }
            
            .burger-btn {
                display: block;
            }
            
            .nav-links {
                position: fixed;
                top: 0;
                right: -100%;
                width: 70%;
                max-width: 280px;
                height: 100vh;
                background: white;
                flex-direction: column;
                align-items: flex-start;
                padding: 80px 24px 24px;
                gap: 20px;
                transition: 0.3s;
                box-shadow: -2px 0 10px rgba(0,0,0,0.1);
                z-index: 100;
            }
            
            .nav-links.active {
                right: 0;
            }
            
            .nav-links a, .nav-links button {
                font-size: 18px;
                width: 100%;
                text-align: left;
            }
            
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
                padding: 24px 0;
            }
            
            .hero {
                padding: 40px 0;
            }
            
            .hero h1 {
                font-size: 28px;
            }
            
            .hero p {
                font-size: 16px;
            }
            
            .cart-table {
                min-width: 500px;
            }
            
            .cart-wrapper {
                overflow-x: auto;
            }
        }
        
        @media (min-width: 769px) and (max-width: 1024px) {
            .product-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 24px;
            }
        }
        
        @media (min-width: 1025px) {
            .burger-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="overlay" id="overlay"></div>
    
    <header class="header">
        <div class="container header-inner">
            <a href="/" class="logo">ARCHIVE 99</a>
            
            <button class="burger-btn" id="burgerBtn">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <div class="nav-links" id="navLinks">
                @auth
                    @if(auth()->user()->role_id == 2 || auth()->user()->role_id == 3)
                        <div class="notification-bell" id="notificationBell">
                            🔔
                            <span class="notification-count" id="notificationCount">0</span>
                        </div>
                    @endif
                @endauth
                
                <a href="/catalog">КАТАЛОГ</a>
                
                @auth
                    @if(auth()->user()->role_id == 3)
                    <a href="{{ route('admin.dashboard') }}">АДМИНКА</a>
                        <a href="/admin/seller-requests">ЗАЯВКИ</a>
                    @endif
                    
                    <a href="{{ route('cart.index') }}" class="cart-badge">
                        КОРЗИНА
                        @php
                            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                        @endphp
                        @if($cartCount > 0)
                            <span class="badge-count">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.edit') }}">ЛИЧНЫЙ КАБИНЕТ</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">ВЫЙТИ</button>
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
    <div id="notificationsModal" style="display: none; position: fixed; top: 60px; right: 20px; width: 350px; max-width: calc(100% - 40px); background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); z-index: 1000; max-height: 500px; overflow-y: auto;">
        <div style="padding: 16px; border-bottom: 1px solid #EAEAEA; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 18px;">Уведомления</h3>
            <button id="markAllReadBtn" style="background: none; border: none; color: #C8312B; cursor: pointer;">Прочитать всё</button>
        </div>
        <div id="notificationsList" style="padding: 8px;">
            <div style="text-align: center; padding: 40px; color: #8A8A8A;">Загрузка...</div>
        </div>
    </div>

    <script>
        const burgerBtn = document.getElementById('burgerBtn');
        const navLinks = document.getElementById('navLinks');
        const overlay = document.getElementById('overlay');
        
        if (burgerBtn) {
            burgerBtn.addEventListener('click', function() {
                navLinks.classList.toggle('active');
                overlay.classList.toggle('active');
                document.body.style.overflow = navLinks.classList.contains('active') ? 'hidden' : '';
            });
        }
        
        if (overlay) {
            overlay.addEventListener('click', function() {
                navLinks.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        }
        
        document.querySelectorAll('.nav-links a, .nav-links button').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
        @auth
        @if(auth()->user()->role_id == 2 || auth()->user()->role_id == 3)
        const csrfToken = '{{ csrf_token() }}';
        
        function loadNotifications() {
            fetch('/notifications')
                .then(response => response.json())
                .then(data => {
                    const count = data.unread_count;
                    const countElement = document.getElementById('notificationCount');
                    if (count > 0) {
                        countElement.style.display = 'block';
                        countElement.textContent = count > 99 ? '99+' : count;
                    } else {
                        countElement.style.display = 'none';
                    }
                    
                    const listElement = document.getElementById('notificationsList');
                    if (data.notifications.length === 0) {
                        listElement.innerHTML = '<div style="text-align: center; padding: 40px; color: #8A8A8A;">Нет уведомлений</div>';
                    } else {
                        let html = '';
                        data.notifications.forEach(notif => {
                            const isReadClass = notif.is_read ? 'opacity: 0.6;' : 'background: #FFF3E0;';
                            html += `
                                <div class="notification-item" data-id="${notif.id}" data-order-id="${notif.order_id}" style="padding: 12px; border-bottom: 1px solid #EAEAEA; cursor: pointer; ${isReadClass}">
                                    <div style="font-weight: 600; margin-bottom: 4px;">${notif.title}</div>
                                    <div style="font-size: 12px; color: #666; white-space: pre-line;">${notif.message.substring(0, 100)}${notif.message.length > 100 ? '...' : ''}</div>
                                    <div style="font-size: 10px; color: #999; margin-top: 8px;">${new Date(notif.created_at).toLocaleString('ru-RU')}</div>
                                </div>
                            `;
                        });
                        listElement.innerHTML = html;
                        
                        document.querySelectorAll('.notification-item').forEach(item => {
                            item.addEventListener('click', function() {
                                const id = this.dataset.id;
                                const orderId = this.dataset.orderId;
                                fetch(`/notifications/${id}/read`, { 
                                    method: 'POST', 
                                    headers: { 'X-CSRF-TOKEN': csrfToken } 
                                })
                                .then(() => {
                                    loadNotifications();
                                    window.location.href = '/orders/' + orderId;
                                });
                            });
                        });
                    }
                });
        }
        
        const bell = document.getElementById('notificationBell');
        const modal = document.getElementById('notificationsModal');
        
        if (bell) {
            bell.addEventListener('click', function(e) {
                e.stopPropagation();
                if (modal.style.display === 'none' || modal.style.display === '') {
                    loadNotifications();
                    modal.style.display = 'block';
                } else {
                    modal.style.display = 'none';
                }
            });
        }
        
        document.addEventListener('click', function(e) {
            if (modal && !modal.contains(e.target) && bell && !bell.contains(e.target)) {
                modal.style.display = 'none';
            }
        });
        
        const markAllBtn = document.getElementById('markAllReadBtn');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', function() {
                fetch('/notifications/read-all', { 
                    method: 'POST', 
                    headers: { 'X-CSRF-TOKEN': csrfToken } 
                })
                .then(() => loadNotifications());
            });
        }
        
        loadNotifications();
        setInterval(loadNotifications, 30000);
        @endif
        @endauth
    </script>
</body>
</html>