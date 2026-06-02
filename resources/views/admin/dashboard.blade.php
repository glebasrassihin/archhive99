@extends('layouts.app')

@section('content')
<div class="container" style="padding: 32px 0;">
    <h1 style="font-size: 28px; margin-bottom: 24px;">Панель управления</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 32px;">
        <!-- Пользователи -->
        <div style="background: #F5F5F5; padding: 24px; border-radius: 12px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 12px;">👥</div>
            <div style="font-size: 32px; font-weight: bold;">{{ $totalUsers }}</div>
            <div style="color: #666;">Всего пользователей</div>
        </div>
        
        <!-- Товары в каталоге -->
        <div style="background: #F5F5F5; padding: 24px; border-radius: 12px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 12px;">👕</div>
            <div style="font-size: 32px; font-weight: bold;">{{ $totalProducts }}</div>
            <div style="color: #666;">Товаров в каталоге</div>
        </div>
        
        <!-- На модерации -->
        <div style="background: #FFF3E0; padding: 24px; border-radius: 12px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 12px;">⏳</div>
            <div style="font-size: 32px; font-weight: bold;">{{ $pendingProducts }}</div>
            <div style="color: #E65100;">Товаров на модерации</div>
        </div>
        
        <!-- Заказы -->
        <div style="background: #F5F5F5; padding: 24px; border-radius: 12px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 12px;">📦</div>
            <div style="font-size: 32px; font-weight: bold;">{{ $totalOrders }}</div>
            <div style="color: #666;">Всего заказов</div>
        </div>
        
        <!-- Выручка -->
        <div style="background: #E8F5E9; padding: 24px; border-radius: 12px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 12px;">💰</div>
            <div style="font-size: 32px; font-weight: bold;">{{ number_format($totalRevenue, 0, ',', ' ') }} ₽</div>
            <div style="color: #2E7D32;">Общая выручка</div>
        </div>
    </div>
    
    <div style="background: #F5F5F5; padding: 20px; border-radius: 12px;">
        <h3>Быстрые действия</h3>
        <div style="display: flex; gap: 16px; margin-top: 16px; flex-wrap: wrap;">
            <a href="{{ route('admin.products') }}" class="btn-primary" style="text-decoration: none;">📋 Модерация товаров</a>
            <a href="{{ route('admin.seller-requests') }}" class="btn-primary" style="text-decoration: none;">📝 Заявки продавцов</a>
            <a href="{{ route('admin.orders') }}" class="btn-primary" style="text-decoration: none;">📦 Управление заказами</a>
            <a href="{{ route('admin.users') }}" class="btn-primary" style="text-decoration: none;">👥 Пользователи</a>
        </div>
    </div>
</div>
@endsection