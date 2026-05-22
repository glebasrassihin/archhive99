@extends('layouts.app')

@section('content')
<div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 64px; padding: 48px 0;">
    <div>
        <div class="product-image" style="background: #F5F5F5;">
            @if($product->mainImage)
                <img src="{{ asset('storage/' . $product->mainImage->image_path) }}" alt="{{ $product->name }}" style="width: 100%;">
            @endif
        </div>
        @if($product->images->count() > 1)
            <div style="display: flex; gap: 8px; margin-top: 16px;">
                @foreach($product->images as $img)
                    <img src="{{ asset('storage/' . $img->image_path) }}" style="width: 80px; height: 80px; object-fit: cover;">
                @endforeach
            </div>
        @endif
    </div>
    
    <div>
        <div class="product-brand" style="font-size: 14px;">{{ $product->brand ?? 'VINTAGE' }} · {{ $product->year ?? 'N/A' }}</div>
        <h1 style="font-size: 32px; margin: 8px 0 16px;">{{ $product->name }}</h1>
        <div class="product-price" style="font-size: 28px; margin-bottom: 24px;">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
        
        <div style="margin-bottom: 24px;">
            <p style="color: #5A5A5A; margin-bottom: 8px;">Состояние: <strong>{{ $product->condition }}</strong></p>
            <p style="color: #5A5A5A;">Размер: <strong>{{ $product->size ?? 'Не указан' }}</strong></p>
        </div>
        
        <p style="margin-bottom: 32px; line-height: 1.6;">{{ $product->description }}</p>
        
        @auth
            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                @csrf
                <button type="submit" class="btn-primary" style="width: 100%; padding: 16px; font-size: 16px;">Добавить в корзину</button>
            </form>
        @else
            <a href="/login" class="btn-primary" style="display: block; text-align: center; padding: 16px;">Войдите, чтобы купить</a>
        @endauth
        
        <div style="margin-top: 32px; padding-top: 32px; border-top: 1px solid #EAEAEA;">
            <p style="font-size: 14px; color: #8A8A8A;">Продавец: {{ $product->user->name }} · Просмотров: {{ $product->views }}</p>
        </div>
    </div>
</div>
@endsection