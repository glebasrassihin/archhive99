@extends('layouts.app')

@section('content')
<div class="container" style="padding: 32px 0;">
    <h1 style="font-size: 28px; margin-bottom: 24px;">Управление пользователями</h1>
    
    @if(session('success'))
        <div style="background: #E8F5E9; padding: 12px; margin-bottom: 20px; border-radius: 8px; color: #2E7D32;">
            {{ session('success') }}
        </div>
    @endif
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #F5F5F5; border-bottom: 1px solid #EAEAEA;">
                    <th style="padding: 12px; text-align: left;">ID</th>
                    <th style="padding: 12px; text-align: left;">Имя</th>
                    <th style="padding: 12px; text-align: left;">Email</th>
                    <th style="padding: 12px; text-align: left;">Роль</th>
                    <th style="padding: 12px; text-align: left;">Действия</th>
                 </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr style="border-bottom: 1px solid #EAEAEA;">
                        <td style="padding: 12px;">{{ $user->id }}</td>
                        <td style="padding: 12px;">{{ $user->name }}</td>
                        <td style="padding: 12px;">{{ $user->email }}</td>
                        <td style="padding: 12px;">
                            <form method="POST" action="{{ route('admin.user.updateRole', $user->id) }}" style="display: flex; align-items: center; gap: 8px;">
                                @csrf
                                <select name="role_id" style="padding: 6px 12px; border: 1px solid #EAEAEA; border-radius: 4px;">
                                    <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>Покупатель</option>
                                    <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Продавец</option>
                                    <option value="3" {{ $user->role_id == 3 ? 'selected' : '' }}>Администратор</option>
                                </select>
                                <button type="submit" style="background: #0A0A0A; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">Сохранить</button>
                            </form>
                        </td>
                        <td style="padding: 12px;">
                            @if($user->id != auth()->id())
                                <form method="POST" action="{{ route('admin.user.destroy', $user->id) }}" onsubmit="return confirm('Удалить пользователя {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #C62828; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">Удалить</button>
                                </form>
                            @else
                                <span style="color: #999;">Вы</span>
                            @endif
                        </td>
                     </tr>
                @endforeach
            </tbody>
         </table>
    </div>
    
    <div style="margin-top: 24px;">
        {{ $users->links() }}
    </div>
</div>
@endsection