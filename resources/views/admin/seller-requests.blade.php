@extends('layouts.app')

@section('content')
<div class="container" style="padding: 48px 0;">
    <h1 style="font-size: 32px; margin-bottom: 24px;">Заявки на статус продавца</h1>
    
    @foreach($requests as $req)
    <div style="background: #F5F5F5; padding: 20px; margin-bottom: 20px;">
        <p><strong>Пользователь:</strong> {{ $req->user->name }} ({{ $req->user->email }})</p>
        <p><strong>Полное имя:</strong> {{ $req->full_name }}</p>
        <p><strong>Телефон:</strong> {{ $req->phone }}</p>
        <p><strong>Паспорт:</strong> {{ $req->passport_number ?? 'Не указан' }}</p>
        <p><strong>Instagram:</strong> {{ $req->instagram ?? 'Не указан' }}</p>
        <p><strong>Telegram:</strong> {{ $req->telegram ?? 'Не указан' }}</p>
        <p><strong>Опыт:</strong> {{ $req->experience ?? 'Не указан' }}</p>
        <p><strong>Причина:</strong> {{ $req->reason ?? 'Не указана' }}</p>
        <p><strong>Статус:</strong> 
            @if($req->status == 'pending') ⏳ На рассмотрении
            @elseif($req->status == 'approved') ✅ Одобрена
            @else ❌ Отклонена
            @endif
        </p>
        
        @if($req->status == 'pending')
        <div style="margin-top: 16px; display: flex; gap: 16px;">
            <form method="POST" action="{{ route('admin.seller-requests.approve', $req->id) }}">
                @csrf
                <button type="submit" style="background: #2E7D32; color: white; border: none; padding: 8px 20px;">✅ Одобрить</button>
            </form>
            <form method="POST" action="{{ route('admin.seller-requests.reject', $req->id) }}">
                @csrf
                <button type="submit" style="background: #C62828; color: white; border: none; padding: 8px 20px;">❌ Отклонить</button>
            </form>
        </div>
        @endif
    </div>
    @endforeach
</div>
@endsection