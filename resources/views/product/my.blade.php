@extends('layouts.app')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin: 48px 0 24px;">
        <h1 style="font-size: 32px;">Мои товары</h1>
        <a href="/product/create" class="btn-primary" style="text-decoration: none;">+ Добавить товар</a>
    </div>
    
    <div class="product-grid">
        @forelse($products as $product)
            <div class="product-card">
                <div class="product-image">
                    @if($product->mainImage)
                        <img src="{{ asset('storage/' . $product->mainImage->image_path) }}">
                    @endif
                </div>
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                <div style="margin-top: 8px;">
                    <span style="font-size: 12px; background: 
                        @if($product->status == 'approved') #E8F5E9; color: #2E7D32;
                        @elseif($product->status == 'pending') #FFF3E0; color: #E65100;
                        @else #FFEBEE; color: #C62828;
                        @endif
                        padding: 4px 8px;">
                        @if($product->status == 'approved') ОДОБРЕН
                        @elseif($product->status == 'pending') НА МОДЕРАЦИИ
                        @else ОТКЛОНЁН
                        @endif
                    </span>
                </div>
                <a href="/product/{{ $product->id }}/edit" style="display: inline-block; margin-top: 12px; color: #C8312B;">Редактировать</a>
            </div>
        @empty
            <p>У вас пока нет товаров</p>
        @endforelse
    </div>
</div>
@endsection