@extends('layouts.app')

@section('content')
<div class="container" style="padding: 48px 0;">
    <div style="display: flex; gap: 32px;">
        <div style="width: 280px; flex-shrink: 0;">
            <form method="GET" action="{{ route('catalog') }}">
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 500; margin-bottom: 8px;">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Название товара..."
                    style="width: 100%; padding: 10px; border: 1px solid #EAEAEA;">
                </div>
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 500; margin-bottom: 8px;">Категория</label>
                    <select name="category" style="width: 100%; padding: 10px; border: 1px solid #EAEAEA;">
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 500; margin-bottom: 8px;">Бренд</label>
                    <input type="text" name="brand" value="{{ request('brand') }}" 
                    placeholder="Nike, Supreme..."
                    style="width: 100%; padding: 10px; border: 1px solid #EAEAEA;">
                </div>
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 500; margin-bottom: 8px;">Размер</label>
                    <select name="size" style="width: 100%; padding: 10px; border: 1px solid #EAEAEA;">
                        <option value="">Все размеры</option>
                        @foreach($sizes as $size)
                            <option value="{{ $size }}" {{ request('size') == $size ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 500; margin-bottom: 8px;">Цена</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="number" name="price_min" value="{{ request('price_min') }}" 
                        placeholder="от" style="width: 50%; padding: 10px; border: 1px solid #EAEAEA;">
                        <input type="number" name="price_max" value="{{ request('price_max') }}" 
                        placeholder="до" style="width: 50%; padding: 10px; border: 1px solid #EAEAEA;">
                    </div>
                </div>
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 500; margin-bottom: 8px;">Сортировка</label>
                    <select name="sort" style="width: 100%; padding: 10px; border: 1px solid #EAEAEA;">
                        <option value="">По умолчанию</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Цена: по возрастанию</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Цена: по убыванию</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Сначала новые</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%;">Применить фильтры</button>
                
                <a href="{{ route('catalog') }}" style="display: block; text-align: center; margin-top: 12px; color: #C8312B;">
                    Сбросить все
                </a>
            </form>
        </div>
        <div style="flex: 1;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 24px;">Каталог</h2>
                <p style="color: #666;">Найдено: {{ $products->total() }} товаров</p>
            </div>
            
            @if($products->isEmpty())
                <div style="text-align: center; padding: 48px; background: #F5F5F5;">
                    <p>Товаров не найдено</p>
                </div>
            @else
                <div class="product-grid">
                    @foreach($products as $product)
                        <a href="{{ route('product.show', $product->id) }}" class="product-card">
                            <div class="product-image">
                                @if($product->mainImage)
                                    <img src="{{ asset('storage/' . $product->mainImage->image_path) }}" alt="{{ $product->name }}">
                                @else
                                    <img src="https://placehold.co/400x400/EAEAEA/8A8A8A?text=No+Image">
                                @endif
                            </div>
                            <div class="product-brand">{{ $product->brand ?? 'VINTAGE' }}</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                        </a>
                    @endforeach
                </div>
                <div style="margin-top: 32px;">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection