@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px; margin: 48px auto;">
    <h1 style="font-size: 32px; margin-bottom: 32px;">Добавить товар</h1>
    
    <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Название *</label>
            <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Категория *</label>
            <select name="category_id" required style="width: 100%; padding: 12px;">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Бренд</label>
            <input type="text" name="brand" style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Размер</label>
            <input type="text" name="size" placeholder="S, M, L, XL / 40-45" style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Состояние *</label>
            <select name="condition" required style="width: 100%; padding: 12px;">
                <option value="Отличное">Отличное</option>
                <option value="Хорошее">Хорошее</option>
                <option value="Есть дефекты">Есть дефекты</option>
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Цена (₽) *</label>
            <input type="number" name="price" required style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Описание *</label>
            <textarea name="description" rows="5" required style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;"></textarea>
        </div>
        
        <div style="margin-bottom: 32px;">
            <label style="display: block; margin-bottom: 8px;">Фотографии (минимум 1)</label>
            <input type="file" name="images[]" multiple accept="image/*" required style="width: 100%;">
        </div>
        
        <button type="submit" class="btn-primary" style="padding: 14px 32px;">Опубликовать</button>
    </form>
</div>
@endsection