@extends('layouts.app')

@section('content')
<div class="container" style="padding: 32px 0;">
    <h1 style="font-size: 28px; margin-bottom: 24px;">Корзина</h1>
    
    @if($cartItems->isEmpty())
        <div style="text-align: center; padding: 48px; background: #F5F5F5; border-radius: 8px;">
            <p>Ваша корзина пуста</p>
            <a href="/catalog" class="btn-primary" style="display: inline-block; margin-top: 16px;">Перейти в каталог</a>
        </div>
    @else
        <div class="cart-mobile" style="display: none; flex-direction: column; gap: 16px;">
            @foreach($cartItems as $item)
                <div style="background: #F5F5F5; padding: 16px; border-radius: 12px;">
                    <div style="display: flex; gap: 16px;">
                        @if($item->product->mainImage)
                            <img src="{{ asset('storage/' . $item->product->mainImage->image_path) }}" 
                                style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                        @else
                            <div style="width: 100px; height: 100px; background: #EAEAEA; border-radius: 8px;"></div>
                        @endif
                        <div style="flex: 1;">
                            <h3 style="font-size: 16px; margin-bottom: 4px;">{{ $item->product->name }}</h3>
                            <p style="color: #666; font-size: 12px; margin-bottom: 8px;">{{ $item->product->brand ?? 'Без бренда' }}</p>
                            <p style="font-weight: bold; font-size: 16px; color: #0A0A0A;">{{ number_format($item->product->price, 0, ',', ' ') }} ₽</p>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding-top: 12px; border-top: 1px solid #EAEAEA;">
                        <form method="POST" action="{{ route('cart.update', $item->id) }}" style="display: flex; align-items: center; gap: 8px;">
                            @csrf
                            <label style="font-size: 14px;">Кол-во:</label>
                            <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                min="1" max="99" 
                                style="width: 60px; padding: 8px; border: 1px solid #EAEAEA; text-align: center; border-radius: 6px;">
                            <button type="submit" style="background: none; border: none; color: #C8312B; cursor: pointer; font-size: 12px;">🔄</button>
                        </form>
                        <div>
                            <span style="font-weight: bold;">{{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} ₽</span>
                        </div>
                        <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #C62828; cursor: pointer;">🗑️</button>
                        </form>
                    </div>
                </div>
            @endforeach
            <div style="margin-top: 16px; padding: 16px; background: #0A0A0A; color: white; border-radius: 12px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 18px; font-weight: bold;">Итого:</span>
                <span style="font-size: 22px; font-weight: bold;">{{ number_format($total, 0, ',', ' ') }} ₽</span>
            </div>
            <a href="{{ route('checkout') }}" class="btn-primary" style="text-align: center; width: 100%; padding: 14px; font-size: 16px; border-radius: 8px;">Оформить заказ</a>
        </div>

        <div class="cart-desktop" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="border-bottom: 1px solid #EAEAEA;">
                        <th style="padding: 12px 8px; text-align: left;">Товар</th>
                        <th style="padding: 12px 8px; text-align: left;">Цена</th>
                        <th style="padding: 12px 8px; text-align: left;">Количество</th>
                        <th style="padding: 12px 8px; text-align: left;">Сумма</th>
                        <th style="padding: 12px 8px; text-align: left;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr style="border-bottom: 1px solid #EAEAEA;">
                            <td style="padding: 16px 8px;">
                                <div style="display: flex; align-items: center; gap: 16px;">
                                    @if($item->product->mainImage)
                                        <img src="{{ asset('storage/' . $item->product->mainImage->image_path) }}" 
                                            style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                                    @else
                                        <div style="width: 70px; height: 70px; background: #EAEAEA; border-radius: 8px;"></div>
                                    @endif
                                    <div>
                                        <strong style="font-size: 16px;">{{ $item->product->name }}</strong>
                                        <br>
                                        <span style="font-size: 12px; color: #666;">{{ $item->product->brand ?? 'Без бренда' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 16px 8px;">{{ number_format($item->product->price, 0, ',', ' ') }} ₽</td>
                            <td style="padding: 16px 8px;">
                                <form method="POST" action="{{ route('cart.update', $item->id) }}" style="display: flex; align-items: center; gap: 8px;">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                        min="1" max="99" 
                                        style="width: 70px; padding: 8px; border: 1px solid #EAEAEA; text-align: center; border-radius: 6px;">
                                    <button type="submit" style="background: #F5F5F5; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer;">Обновить</button>
                                </form>
                            </td>
                            <td style="padding: 16px 8px; font-weight: bold;">
                                {{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} ₽
                            </td>
                            <td style="padding: 16px 8px;">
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
            <div style="text-align: right; margin-top: 24px; padding-top: 24px; border-top: 1px solid #EAEAEA;">
                <p style="font-size: 24px; font-weight: 600;">Итого: {{ number_format($total, 0, ',', ' ') }} ₽</p>
                <a href="{{ route('checkout') }}" class="btn-primary" style="display: inline-block; margin-top: 16px; padding: 14px 48px; border-radius: 8px;">Оформить заказ</a>
            </div>
        </div>
    @endif
</div>

<style>
    @media (max-width: 768px) {
        .cart-desktop {
            display: none !important;
        }
        .cart-mobile {
            display: flex !important;
        }
    }
    
    @media (min-width: 769px) {
        .cart-mobile {
            display: none !important;
        }
        .cart-desktop {
            display: block !important;
        }
    }
</style>
@endsection