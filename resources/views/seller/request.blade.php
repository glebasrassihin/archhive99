@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin: 48px auto; padding: 0 16px;">
    <h1 style="font-size: 32px; margin-bottom: 8px;">Стать продавцом</h1>
    <p style="color: #5A5A5A; margin-bottom: 32px;">Заполните форму, чтобы подать заявку на статус продавца</p>
    
    <form method="POST" action="{{ route('seller.request.store') }}" style="background: #F5F5F5; padding: 24px;">
        @csrf
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Полное имя *</label>
            <input type="text" name="full_name" value="{{ old('full_name') }}" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Телефон *</label>
            <input type="tel" name="phone" value="{{ old('phone') }}" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Номер паспорта (для верификации)</label>
            <input type="text" name="passport_number" value="{{ old('passport_number') }}" 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Instagram (ссылка)</label>
            <input type="url" name="instagram" value="{{ old('instagram') }}" 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Telegram (username)</label>
            <input type="text" name="telegram" value="{{ old('telegram') }}" 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Опыт продаж (необязательно)</label>
            <textarea name="experience" rows="3" style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">{{ old('experience') }}</textarea>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Почему вы хотите стать продавцом?</label>
            <textarea name="reason" rows="3" style="width: 100%; padding: 12px; border: 1px solid #EAEAEA;">{{ old('reason') }}</textarea>
        </div>
        
        <button type="submit" class="btn-primary" style="width: 100%; padding: 14px;">Отправить заявку</button>
    </form>
</div>
@endsection