@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px; margin: 32px auto;">
    <h1 style="font-size: 28px; margin-bottom: 8px;">Заказ №{{ $order->order_number }}</h1>
    <p style="color: #666; margin-bottom: 24px;">от {{ $order->created_at->format('d.m.Y H:i') }}</p>
    
    <div style="background: #F5F5F5; padding: 20px; margin-bottom: 20px; border-radius: 8px;">
        <h3>Статус заказа</h3>
        <span style="background: 
            @if($order->status == 'pending') #FFF3E0; color: #E65100;
            @elseif($order->status == 'paid') #E3F2FD; color: #1565C0;
            @elseif($order->status == 'shipped') #E8F5E9; color: #2E7D32;
            @elseif($order->status == 'completed') #E8F5E9; color: #2E7D32;
            @else #FFEBEE; color: #C62828;
            @endif
            padding: 4px 12px; border-radius: 20px; font-size: 14px; display: inline-block;">
            @if($order->status == 'pending') Ожидает оплаты
            @elseif($order->status == 'paid') Оплачен
            @elseif($order->status == 'shipped') Отправлен
            @elseif($order->status == 'completed') Выполнен
            @else Отменён
            @endif
        </span>
    </div>
    
    <div style="background: #F5F5F5; padding: 20px; margin-bottom: 20px; border-radius: 8px;">
        <h3 style="margin-bottom: 16px;">Товары</h3>
        @php
            $currentUser = Auth::user();
            $isSeller = ($currentUser->role_id == 2);
            $isAdmin = ($currentUser->role_id == 3);
            $isBuyer = ($order->user_id == $currentUser->id);
        @endphp
        
        @foreach($order->items as $item)
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #DDD;">
                <div>
                    <strong>{{ $item->product->name }}</strong>
                    <br>
                    <span style="font-size: 12px; color: #666;">{{ $item->quantity }} шт × {{ number_format($item->price, 0, ',', ' ') }} ₽</span>
                    <br>
                    <span style="font-size: 11px; color: #999;">Продавец: {{ $item->product->user->name }}</span>
                </div>
                <div style="font-weight: bold;">
                    {{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽
                </div>
            </div>
        @endforeach
        <div style="text-align: right; margin-top: 16px; font-size: 20px; font-weight: bold;">
            Итого: {{ number_format($order->total_amount, 0, ',', ' ') }} ₽
        </div>
    </div>
    
    <div style="background: #F5F5F5; padding: 20px; border-radius: 8px;">
        <h3>Информация о доставке</h3>
        <p><strong>Адрес:</strong> {{ $order->shipping_address }}</p>
        <p><strong>Телефон:</strong> {{ $order->phone ?? 'Не указан' }}</p>
        <p><strong>Способ оплаты:</strong> {{ $order->payment_method == 'cash' ? 'Наличные при получении' : 'Картой при получении' }}</p>
        @if($order->comment)
            <p><strong>Комментарий:</strong> {{ $order->comment }}</p>
        @endif
    </div>
    
    <!-- Блок добавления комментария (только для покупателя) -->
    @if($isBuyer)
        <div style="background: #F5F5F5; padding: 20px; margin-top: 20px; border-radius: 8px;">
            <h3>💬 Комментарий к заказу</h3>
            
            <form method="POST" action="{{ route('orders.addComment', $order) }}" id="commentForm">
                @csrf
                <textarea name="comment" rows="3" placeholder="Добавьте комментарий к заказу (например, удобное время доставки, пожелания по упаковке и т.д.)" 
                          style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 8px; resize: vertical;">{{ $order->comment ?? '' }}</textarea>
                <button type="submit" class="btn-primary" style="margin-top: 12px; padding: 10px 24px;">Сохранить комментарий</button>
            </form>
        </div>
    @endif
    
    <!-- Блок отображения комментария (для продавца и админа) -->
    @if(($isSeller || $isAdmin) && $order->comment)
        <div style="background: #FFF8E1; padding: 20px; margin-top: 20px; border-radius: 8px; border-left: 4px solid #FFC107;">
            <h3>📝 Комментарий покупателя</h3>
            <p style="margin-top: 8px; font-style: italic;">"{{ $order->comment }}"</p>
            <p style="font-size: 11px; color: #999; margin-top: 8px;">Добавлен {{ $order->created_at->format('d.m.Y H:i') }}</p>
        </div>
    @endif
    
    <!-- Кнопки -->
    <div style="margin-top: 24px; text-align: center; display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        @if($isBuyer)
            <a href="{{ route('chat.index', $order) }}" class="btn-primary" style="text-decoration: none; background: #25D366;">
                💬 Чат с продавцом
            </a>
            <a href="/catalog" class="btn-primary" style="text-decoration: none;">Продолжить покупки</a>
        @endif
        
        @if($isSeller || $isAdmin)
            <a href="{{ route('chat.index', $order) }}" class="btn-primary" style="text-decoration: none; background: #25D366;">
                💬 Чат с покупателем
            </a>
            <a href="/catalog" class="btn-outline" style="text-decoration: none;">Вернуться в каталог</a>
        @endif
    </div>
</div>
@endsection