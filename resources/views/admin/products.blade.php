@extends('layouts.app')

@section('content')
<div class="container" style="padding: 32px 0;">
    <h1 style="font-size: 28px; margin-bottom: 24px;">Модерация товаров</h1>
    
    @if(session('success'))
        <div style="background: #E8F5E9; padding: 12px; margin-bottom: 20px; border-radius: 8px; color: #2E7D32;">
            {{ session('success') }}
        </div>
    @endif
    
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
                
                <!-- Кнопки действий -->
                <div style="display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap;">
                    <form method="POST" action="{{ route('admin.product.approve', $product->id) }}">
                        @csrf
                        <button type="submit" style="background: #2E7D32; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px;">
                            ✅ Одобрить
                        </button>
                    </form>
                    
                    <form method="POST" action="{{ route('admin.product.reject', $product->id) }}" id="rejectForm{{ $product->id }}">
                        @csrf
                        <input type="text" name="rejection_reason" placeholder="Причина отклонения" 
                               style="padding: 6px 10px; border: 1px solid #EAEAEA; border-radius: 4px; width: 180px;" required>
                        <button type="submit" style="background: #C62828; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px;">
                            ❌ Отклонить
                        </button>
                    </form>
                    
                    <a href="{{ route('product.edit', $product->id) }}" 
                       style="background: #2196F3; color: white; text-decoration: none; padding: 6px 12px; border-radius: 4px;">
                        ✏️ Редактировать
                    </a>
                    
                    <form method="POST" action="{{ route('admin.product.destroy', $product->id) }}" 
                          onsubmit="return confirm('Удалить товар?')">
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
                    <form method="POST" action="{{ route('admin.product.destroy', $product->id) }}" 
                          onsubmit="return confirm('Удалить товар?')">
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