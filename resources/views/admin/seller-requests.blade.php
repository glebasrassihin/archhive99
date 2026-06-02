@extends('layouts.app')

@section('content')
<div class="container" style="padding: 32px 0;">
    <h1 style="font-size: 28px; margin-bottom: 24px;">Заявки на статус продавца</h1>
    
    @if(session('success'))
        <div style="background: #E8F5E9; padding: 12px; margin-bottom: 20px; border-radius: 8px; color: #2E7D32;">
            {{ session('success') }}
        </div>
    @endif
    
    @forelse($requests as $req)
        <div style="background: #F5F5F5; padding: 20px; margin-bottom: 20px; border-radius: 8px;">
            <p><strong>Пользователь:</strong> {{ $req->user->name }} ({{ $req->user->email }})</p>
            <p><strong>Полное имя:</strong> {{ $req->full_name }}</p>
            <p><strong>Телефон:</strong> {{ $req->phone }}</p>
            <p><strong>Паспорт:</strong> {{ $req->passport_number ?? 'Не указан' }}</p>
            <p><strong>Instagram:</strong> {{ $req->instagram ?? 'Не указан' }}</p>
            <p><strong>Telegram:</strong> {{ $req->telegram ?? 'Не указан' }}</p>
            <p><strong>Опыт продаж:</strong> {{ $req->experience ?? 'Не указан' }}</p>
            <p><strong>Причина:</strong> {{ $req->reason ?? 'Не указана' }}</p>
            <p><strong>Статус:</strong> 
                @if($req->status == 'pending') 
                    <span style="color: #E65100;">⏳ На рассмотрении</span>
                @elseif($req->status == 'approved') 
                    <span style="color: #2E7D32;">✅ Одобрена</span>
                @else 
                    <span style="color: #C62828;">❌ Отклонена</span>
                @endif
            </p>
            @if($req->status == 'rejected' && $req->admin_comment)
                <p><strong>Причина отклонения:</strong> <span style="color: #C62828;">{{ $req->admin_comment }}</span></p>
            @endif
            
            @if($req->status == 'pending')
                <div style="margin-top: 16px; display: flex; gap: 16px; flex-wrap: wrap;">
                    <!-- Форма одобрения -->
                    <form method="POST" action="{{ route('admin.seller-requests.approve', $req->id) }}">
                        @csrf
                        <button type="submit" style="background: #2E7D32; color: white; border: none; padding: 8px 20px; border-radius: 4px; cursor: pointer;">
                            ✅ Одобрить
                        </button>
                    </form>
                    
                    <!-- Форма отклонения с комментарием -->
                    <form method="POST" action="{{ route('admin.seller-requests.reject', $req->id) }}" id="rejectForm{{ $req->id }}">
                        @csrf
                        <input type="text" name="admin_comment" placeholder="Причина отклонения (обязательно)" 
                               style="padding: 8px 12px; border: 1px solid #EAEAEA; border-radius: 4px; width: 250px;" required>
                        <button type="submit" style="background: #C62828; color: white; border: none; padding: 8px 20px; border-radius: 4px; cursor: pointer;">
                            ❌ Отклонить
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div style="text-align: center; padding: 48px; background: #F5F5F5;">
            <p>Нет активных заявок</p>
        </div>
    @endforelse
</div>
@endsection