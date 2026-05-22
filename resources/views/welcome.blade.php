@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>Архивная одежда.<br>Редкие кроссовки.</h1>
            <p>Маркетплейс для коллекционеров, продавцов и ценителей винтажного стритвира</p>
            <a href="/catalog" class="btn-primary" style="display: inline-block;">Смотреть каталог</a>
        </div>
    </section>

    <div class="container">
        <h2 style="font-size: 24px; font-weight: 600; margin: 48px 0 24px;">Популярные товары</h2>
        <div class="product-grid">
            @forelse($products as $product)
                <a href="/product/{{ $product->id }}" class="product-card">
                    <div class="product-image">
                        @if($product->mainImage)
                            <img src="{{ asset('storage/' . $product->mainImage->image_path) }}" alt="{{ $product->name }}">
                        @else
                            <img src="https://placehold.co/400x400/EAEAEA/8A8A8A?text=No+Image" alt="No image">
                        @endif
                    </div>
                    <div class="product-brand">{{ $product->brand ?? 'VINTAGE' }}</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                </a>
            @empty
                <p>Товаров пока нет</p>
            @endforelse
        </div>
    </div>
@endsection