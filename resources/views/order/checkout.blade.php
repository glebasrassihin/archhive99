@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px; margin: 48px auto;">
    <h1 style="font-size: 32px; margin-bottom: 24px;">Оформление заказа</h1>
    
    <div style="background: #F5F5F5; padding: 24px; margin-bottom: 24px; border-radius: 8px;">
        <h3 style="margin-bottom: 16px;">Ваши товары</h3>
        @foreach($cartItems as $item)
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #DDD;">
                <div>
                    <strong>{{ $item->product->name }}</strong>
                    <br>
                    <span style="font-size: 12px; color: #666;">{{ $item->quantity }} шт × {{ number_format($item->product->price, 0, ',', ' ') }} ₽</span>
                </div>
                <div style="font-weight: bold;">
                    {{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} ₽
                </div>
            </div>
        @endforeach
        <div style="text-align: right; margin-top: 16px; font-size: 20px; font-weight: bold;">
            Итого: {{ number_format($total, 0, ',', ' ') }} ₽
        </div>
    </div>
    
    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Адрес доставки *</label>
            <input type="text" name="shipping_address" required 
                   style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Телефон *</label>
            <input type="tel" name="phone" required 
                   style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Способ оплаты *</label>
            <select name="payment_method" required style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 4px;">
                <option value="cash">Наличные при получении</option>
                <option value="card">Картой при получении</option>
            </select>
        </div>
        
        <div style="margin-bottom: 32px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Комментарий к заказу</label>
            <textarea name="comment" rows="3" style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; border-radius: 4px;"></textarea>
        </div>
        
        <button type="submit" class="btn-primary" style="width: 100%; padding: 14px; font-size: 16px;">
            Подтвердить заказ
        </button>
    </form>
</div>
@endsection