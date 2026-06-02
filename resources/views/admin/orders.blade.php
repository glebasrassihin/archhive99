@extends('layouts.app')

@section('content')
<div class="container" style="padding: 32px 0;">
    <h1 style="font-size: 28px; margin-bottom: 24px;">Управление заказами</h1>
    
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
                    <th style="padding: 12px; text-align: left;">Номер заказа</th>
                    <th style="padding: 12px; text-align: left;">Покупатель</th>
                    <th style="padding: 12px; text-align: left;">Сумма</th>
                    <th style="padding: 12px; text-align: left;">Статус</th>
                    <th style="padding: 12px; text-align: left;">Дата</th>
                    <th style="padding: 12px; text-align: left;">Действия</th>
                 </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr style="border-bottom: 1px solid #EAEAEA;">
                        <td style="padding: 12px;">{{ $order->id }}</td>
                        <td style="padding: 12px;">{{ $order->order_number }}</td>
                        <td style="padding: 12px;">{{ $order->user->name }}<br><small>{{ $order->user->email }}</small></td>
                        <td style="padding: 12px;">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</td>
                        <td style="padding: 12px;">
                            <form method="POST" action="{{ route('admin.order.updateStatus', $order->id) }}" style="display: flex; gap: 8px; align-items: center;">
                                @csrf
                                <select name="status" style="padding: 6px; border: 1px solid #EAEAEA; border-radius: 4px;">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Ожидает оплаты</option>
                                    <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>✅ Оплачен</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>📦 Отправлен</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>🎉 Выполнен</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Отменён</option>
                                </select>
                                <button type="submit" style="background: #0A0A0A; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">Обновить</button>
                            </form>
                        </td>
                        <td style="padding: 12px;">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td style="padding: 12px;">
                            <a href="{{ route('orders.show', $order) }}" style="color: #C8312B; text-decoration: none;">Подробнее →</a>
                        </td>
                     </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 24px;">
        {{ $orders->links() }}
    </div>
</div>
@endsection