@extends('layouts.app')

@section('content')
<div class="container" style="padding: 48px 0;">
    <h1 style="font-size: 32px; margin-bottom: 32px;">Корзина</h1>
    
    @if($cartItems->isEmpty())
        <div style="text-align: center; padding: 48px; background: #F5F5F5;">
            <p>Ваша корзина пуста</p>
            <a href="/catalog" class="btn-primary" style="display: inline-block; margin-top: 16px;">Перейти в каталог</a>
        </div>
    @else
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #EAEAEA;">
                    <th style="text-align: left; padding: 12px;">Товар</th>
                    <th style="text-align: left; padding: 12px;">Цена</th>
                    <th style="text-align: left; padding: 12px;">Количество</th>
                    <th style="text-align: left; padding: 12px;">Сумма</th>
                    <th style="text-align: left; padding: 12px;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($cartItems as $item)
                    <tr style="border-bottom: 1px solid #EAEAEA;">
                        <td style="padding: 16px 0;">
                            <div style="display: flex; align-items: center; gap: 16px;">
                                @if($item->product->mainImage)
                                    <img src="{{ asset('storage/' . $item->product->mainImage->image_path) }}" 
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <div style="width: 60px; height: 60px; background: #EAEAEA; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                                        📷
                                    </div>
                                @endif
                                <div>
                                    <strong>{{ $item->product->name }}</strong>
                                    <br>
                                    <span style="font-size: 12px; color: #666;">{{ $item->product->brand ?? 'Без бренда' }}</span>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 16px 0;">{{ number_format($item->product->price, 0, ',', ' ') }} ₽</td>
                        <td style="padding: 16px 0;">
                            <form method="POST" action="{{ route('cart.update', $item->id) }}" style="display: flex; align-items: center; gap: 8px;">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                       min="1" max="99" 
                                       style="width: 60px; padding: 8px; border: 1px solid #EAEAEA; text-align: center;">
                                <button type="submit" style="background: none; border: none; color: #C8312B; cursor: pointer; font-size: 12px;">Обновить</button>
                            </form>
                        </td>
                        <td style="padding: 16px 0; font-weight: bold;">
                            {{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} ₽
                        </td>
                        <td style="padding: 16px 0;">
                            <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #C62828; cursor: pointer;">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div style="text-align: right; margin-top: 32px; padding-top: 24px; border-top: 1px solid #EAEAEA;">
            <p style="font-size: 24px; font-weight: 600;">
                Итого: {{ number_format($total, 0, ',', ' ') }} ₽
            </p>
            <a href="{{ route('checkout') }}" class="btn-primary" style="display: inline-block; margin-top: 16px; padding: 14px 48px;">
                Оформить заказ
            </a>
        </div>
    @endif
</div>
@endsection