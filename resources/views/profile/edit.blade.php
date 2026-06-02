@extends('layouts.app')

@section('content')
<div class="container" style="padding: 32px 0;">
    <h1 style="font-size: 28px; margin-bottom: 24px;">Личный кабинет</h1>
    <div style="display: flex; gap: 8px; border-bottom: 1px solid #EAEAEA; margin-bottom: 24px; flex-wrap: wrap;">
        <a href="{{ route('profile.edit') }}" class="tab {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            👤 Профиль
        </a>
        @if(auth()->user()->role_id == 2 || auth()->user()->role_id == 3)
            <a href="{{ route('my.products') }}" class="tab {{ request()->routeIs('my.products') ? 'active' : '' }}">
                📦 Мои товары
            </a>
        @endif
        <a href="{{ route('orders.index') }}" class="tab {{ request()->routeIs('orders.index') ? 'active' : '' }}">
            📋 История заказов
        </a>
        <a href="{{ route('cart.index') }}" class="tab {{ request()->routeIs('cart.index') ? 'active' : '' }}">
            🛒 Корзина
        </a>
        @if(auth()->user()->role_id == 3)
            <a href="{{ route('admin.users') }}" class="tab {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                👥 Пользователи
            </a>
            <a href="{{ route('admin.seller-requests') }}" class="tab {{ request()->routeIs('admin.seller-requests') ? 'active' : '' }}">
                📝 Заявки
            </a>
        @endif
    </div>
    @if(request()->routeIs('profile.edit'))
        <div style="max-width: 600px; margin: 0 auto;">
            <div style="background: #F5F5F5; padding: 20px; margin-bottom: 24px; border-radius: 12px;">
                <p><strong>Имя:</strong> {{ auth()->user()->name }}</p>
                <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                <p><strong>Роль:</strong> 
                    @if(auth()->user()->role_id == 2) 🏪 ПРОДАВЕЦ
                    @elseif(auth()->user()->role_id == 3) 👑 АДМИНИСТРАТОР
                    @else 👤 ПОКУПАТЕЛЬ @endif
                </p>
            </div>
            
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Имя</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" 
                        style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 8px;">
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" 
                        style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 8px;">
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Телефон</label>
                    <input type="tel" name="phone" value="{{ auth()->user()->phone }}" 
                        style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 8px;">
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Telegram</label>
                    <input type="text" name="telegram" value="{{ auth()->user()->telegram }}" 
                        placeholder="@username"
                        style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 8px;">
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%; padding: 14px; border-radius: 8px;">Сохранить изменения</button>
            </form>
            @if(auth()->user()->role_id == 1)
                @php
                    $sellerRequest = \App\Models\SellerRequest::where('user_id', auth()->id())->first();
                @endphp
                
                @if(!$sellerRequest)
                    <div style="margin-top: 32px; padding: 20px; background: #F5F5F5; border-radius: 12px; text-align: center;">
                        <h3>Стать продавцом</h3>
                        <p>Хотите продавать вещи на Archive 99?</p>
                        <a href="{{ route('seller.request') }}" class="btn-primary" style="display: inline-block;">Подать заявку</a>
                    </div>
                @elseif($sellerRequest->status == 'pending')
                    <div style="margin-top: 32px; padding: 20px; background: #FFF3E0; border-radius: 12px;">
                        <p>⏳ Ваша заявка на рассмотрении. Статус: <strong>На модерации</strong></p>
                    </div>
                @elseif($sellerRequest->status == 'approved')
                    <div style="margin-top: 32px; padding: 20px; background: #E8F5E9; border-radius: 12px;">
                        <p>✅ Ваша заявка одобрена! Теперь вы продавец.</p>
                    </div>
                @elseif($sellerRequest->status == 'rejected')
                    <div style="margin-top: 32px; padding: 20px; background: #FFEBEE; border-radius: 12px;">
                        <p>❌ Заявка отклонена.</p>
                    </div>
                @endif
            @endif
        </div>
    @endif
</div>
@endsection