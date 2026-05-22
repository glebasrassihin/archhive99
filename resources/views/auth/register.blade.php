@extends('layouts.app')

@section('content')
<div style="max-width: 480px; margin: 80px auto; padding: 0 16px;">
    <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 8px;">Регистрация</h1>
    <p style="color: #5A5A5A; margin-bottom: 32px;">Создайте аккаунт в Archive 99</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Имя</label>
            <input type="text" name="name" value="{{ old('name') }}" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; font-size: 16px;">
            @error('name') <p style="color: #C8312B;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; font-size: 16px;">
            @error('email') <p style="color: #C8312B;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Пароль</label>
            <input type="password" name="password" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; font-size: 16px;">
            @error('password') <p style="color: #C8312B;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Подтвердить пароль</label>
            <input type="password" name="password_confirmation" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; font-size: 16px;">
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; padding: 14px;">Зарегистрироваться</button>

        <p style="text-align: center; margin-top: 24px;">
            Уже есть аккаунт? 
            <a href="{{ route('login') }}" style="color: #C8312B; text-decoration: none;">Войти</a>
        </p>
    </form>
</div>
@endsection