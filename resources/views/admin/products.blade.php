@extends('layouts.app')

@section('content')
<div class="container" style="padding: 48px 0;">
    <h1 style="font-size: 32px; margin-bottom: 32px;">Модерация товаров</h1>
    
    <h2 style="margin: 32px 0 16px;">На модерации</h2>
    <div class="product-grid">
        @foreach($pendingProducts as $product)
            <div class="product-card">
                @if($product->mainImage)
                    <div class="product-image">
                        <img src="{{ asset('storage/' . $product->mainImage->image_path) }}" 
                            alt="{{ $product->name }}"
                            style="width: 100%; height: 200px; object-fit: cover;">
                    </div>
                @else
                    <div class="product-image" style="background: #F5F5F5; display: flex; align-items: center; justify-content: center;">
                        <span style="color: #AAA;">Нет фото</span>
                    </div>
                @endif
                
                <div class="product-name" style="margin-top: 12px;"><strong>{{ $product->name }}</strong></div>
                <div style="font-size: 12px; color: #666;">Продавец: {{ $product->user->name }}</div>
                <div class="product-price" style="font-size: 18px; font-weight: bold; margin: 8px 0;">
                    {{ number_format($product->price, 0, ',', ' ') }} ₽
                </div>
                <div style="display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap;">
                    <form method="POST" action="{{ route('admin.product.approve', $product->id) }}">
                        @csrf
                        <button type="submit" style="background: #2E7D32; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px;">
                            ✅ Одобрить
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.product.reject', $product->id) }}">
                        @csrf
                        <button type="submit" style="background: #C62828; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px;">
                            ❌ Отклонить
                        </button>
                    </form>
                    <a href="{{ route('product.edit', $product->id) }}" 
                    style="background: #2196F3; color: white; text-decoration: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; display: inline-block;">
                        ✏️ Редактировать
                    </a>
                    <form method="POST" action="{{ route('admin.product.destroy', $product->id) }}" 
                        onsubmit="return confirm('Вы уверены, что хотите удалить товар «{{ $product->name }}»?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #FF9800; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px;">
                            🗑️ Удалить
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    
    <h2 style="margin: 48px 0 16px;">Одобренные товары</h2>
    <div class="product-grid">
        @foreach($approvedProducts as $product)
            <div class="product-card">
                @if($product->mainImage)
                    <div class="product-image">
                        <img src="{{ asset('storage/' . $product->mainImage->image_path) }}" 
                            alt="{{ $product->name }}"
                            style="width: 100%; height: 200px; object-fit: cover;">
                    </div>
                @else
                    <div class="product-image" style="background: #F5F5F5; display: flex; align-items: center; justify-content: center;">
                        <span style="color: #AAA;">Нет фото</span>
                    </div>
                @endif
                
                <div class="product-name" style="margin-top: 12px;"><strong>{{ $product->name }}</strong></div>
                <div style="font-size: 12px; color: #666;">Продавец: {{ $product->user->name }}</div>
                <div class="product-price" style="font-size: 18px; font-weight: bold; margin: 8px 0;">
                    {{ number_format($product->price, 0, ',', ' ') }} ₽
                </div>
                <div style="display: flex; gap: 8px; margin-top: 12px;">
                    <a href="{{ route('product.edit', $product->id) }}" 
                    style="background: #2196F3; color: white; text-decoration: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; display: inline-block;">
                        ✏️ Редактировать
                    </a>
                    <form method="POST" action="{{ route('admin.product.destroy', $product->id) }}" 
                        onsubmit="return confirm('Вы уверены, что хотите удалить товар «{{ $product->name }}»?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #FF9800; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px;">
                            🗑️ Удалить
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    
    {{ $approvedProducts->links() }}
</div>
@endsection