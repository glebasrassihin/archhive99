@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px; margin: 48px auto;">
    <h1 style="font-size: 32px; margin-bottom: 32px;">Редактировать товар</h1>
    
    <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Название *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Категория *</label>
            <select name="category_id" required style="width: 100%; padding: 12px;">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Бренд</label>
            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Размер</label>
            <input type="text" name="size" value="{{ old('size', $product->size) }}" 
            placeholder="S, M, L, XL / 40-45" 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Состояние *</label>
            <select name="condition" required style="width: 100%; padding: 12px;">
                <option value="Отличное" {{ $product->condition == 'Отличное' ? 'selected' : '' }}>Отличное</option>
                <option value="Хорошее" {{ $product->condition == 'Хорошее' ? 'selected' : '' }}>Хорошее</option>
                <option value="Есть дефекты" {{ $product->condition == 'Есть дефекты' ? 'selected' : '' }}>Есть дефекты</option>
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Цена (₽) *</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Описание *</label>
            <textarea name="description" rows="5" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">{{ old('description', $product->description) }}</textarea>
        </div>
        
        <div style="margin-bottom: 32px;">
            <label style="display: block; margin-bottom: 8px;">Фотографии</label>
            <input type="file" name="images[]" multiple accept="image/*" style="width: 100%;">
            <p style="font-size: 12px; color: #8A8A8A; margin-top: 8px;">Оставьте пустым, если не хотите менять фото</p>
        </div>
        @if($product->images->count() > 0)
        <div style="margin-bottom: 32px;">
            <label style="display: block; margin-bottom: 8px;">Текущие фото</label>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                @foreach($product->images as $image)
                    <img src="{{ asset('storage/' . $image->image_path) }}" style="width: 80px; height: 80px; object-fit: cover;">
                @endforeach
            </div>
        </div>
        @endif
        <button type="submit" class="btn-primary" style="padding: 14px 32px;">Сохранить изменения</button>
        <a href="/my-products" class="btn-outline" style="display: inline-block; margin-left: 16px; text-decoration: none;">Отмена</a>
    </form>
</div>
@endsection