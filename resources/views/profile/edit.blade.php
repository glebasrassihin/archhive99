@extends('layouts.app')

@section('content')
<div class="container" style="padding: 48px 0;">
    <div style="background: #F5F5F5; padding: 24px; max-width: 600px; margin: 0 auto;">
        <h2 style="font-size: 24px; margin-bottom: 24px;">Настройки профиля</h2>
        
        <p><strong>Имя:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        
        <p>
            <strong>Роль:</strong> 
            @if(auth()->user()->role_id == 2)
                🏪 ПРОДАВЕЦ
            @elseif(auth()->user()->role_id == 3)
                👑 АДМИНИСТРАТОР
            @else
                👤 ПОКУПАТЕЛЬ
            @endif
        </p>
        
        <form method="POST" action="{{ route('profile.update') }}" style="margin-top: 24px;">
            @csrf
            @method('PATCH')
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px;">Имя</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" 
                style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px;">Email</label>
                <input type="email" name="email" value="{{ auth()->user()->email }}" 
                style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
            </div>
            
            <button type="submit" class="btn-primary">Обновить профиль</button>
        </form>
        @if(auth()->user()->role_id == 1)
            @php
                $hasPendingRequest = \App\Models\SellerRequest::where('user_id', auth()->id())
                    ->where('status', 'pending')->exists();
            @endphp
            
            @if(!$hasPendingRequest)
                <div style="margin-top: 24px; padding: 20px; background: white; text-align: center;">
                    <p style="margin-bottom: 12px;">Хотите продавать вещи на Archive 99?</p>
                    <a href="{{ route('seller.request') }}" class="btn-primary" style="text-decoration: none; display: inline-block;">Подать заявку на продавца</a>
                </div>
            @else
                <div style="margin-top: 24px; padding: 20px; background: #FFF3E0; text-align: center;">
                    <p>⏳ Ваша заявка на рассмотрении. Мы свяжемся с вами.</p>
                </div>
            @endif
        @endif
        
        <form method="POST" action="{{ route('logout') }}" style="margin-top: 24px;">
            @csrf
            <button type="submit" style="background: none; border: 1px solid #C8312B; color: #C8312B; padding: 10px 20px; cursor: pointer;">
                Выйти из аккаунта
            </button>
        </form>
    </div>
</div>
@endsection