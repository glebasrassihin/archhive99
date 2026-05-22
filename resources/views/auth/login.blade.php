@extends('layouts.app')

@section('content')
<div style="max-width: 480px; margin: 80px auto; padding: 0 16px;">
    <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 8px;">Вход</h1>
    <p style="color: #5A5A5A; margin-bottom: 32px;">Добро пожаловать в Archive 99</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; font-size: 16px;">
            @error('email') 
                <p style="color: #C8312B; font-size: 12px; margin-top: 4px;">{{ $message }}</p> 
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Пароль</label>
            <input type="password" name="password" required 
            style="width: 100%; padding: 12px; border: 1px solid #EAEAEA; font-size: 16px;">
        </div>

        <div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
            <label style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="remember"> Запомнить меня
            </label>
            <a href="{{ route('password.request') }}" style="color: #C8312B; text-decoration: none; font-size: 14px;">
                Забыли пароль?
            </a>
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; padding: 14px;">Войти</button>

        <p style="text-align: center; margin-top: 24px;">
            Нет аккаунта? 
            <a href="{{ route('register') }}" style="color: #C8312B; text-decoration: none;">Зарегистрироваться</a>
        </p>
    </form>
</div>
@endsection