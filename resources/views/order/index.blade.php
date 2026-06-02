@extends('layouts.app')

@section('content')
<div class="container" style="padding: 48px 0;">
    <h1 style="font-size: 32px; margin-bottom: 24px;">Мои заказы</h1>
    
    @forelse($orders as $order)
        <div style="background: #F5F5F5; padding: 20px; margin-bottom: 20px; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                <div>
                    <strong>Заказ #{{ $order->order_number }}</strong>
                    <br>
                    <span style="font-size: 14px; color: #666;">{{ $order->created_at->format('d.m.Y H:i') }}</span>
                </div>
                <div>
                    <span style="font-size: 20px; font-weight: bold;">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</span>
                </div>
                <div>
                    <span style="background: 
                        @if($order->status == 'pending') #FFF3E0; color: #E65100;
                        @elseif($order->status == 'paid') #E3F2FD; color: #1565C0;
                        @elseif($order->status == 'shipped') #E8F5E9; color: #2E7D32;
                        @else #FFEBEE; color: #C62828;
                        @endif
                        padding: 4px 12px; border-radius: 20px; font-size: 12px;">
                        @if($order->status == 'pending') Ожидает оплаты
                        @elseif($order->status == 'paid') Оплачен
                        @elseif($order->status == 'shipped') Отправлен
                        @elseif($order->status == 'completed') Выполнен
                        @else Отменён
                        @endif
                    </span>
                </div>
                <a href="{{ route('orders.show', $order) }}" style="color: #C8312B;">Подробнее →</a>
            </div>
        </div>
    @empty
        <div style="text-align: center; padding: 48px; background: #F5F5F5;">
            <p>У вас пока нет заказов</p>
            <a href="/catalog" class="btn-primary" style="display: inline-block; margin-top: 16px;">Перейти в каталог</a>
        </div>
    @endforelse
    
    {{ $orders->links() }}
</div>
@endsection