<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Order $order)
    {
        $user = Auth::user();
        
        // Проверяем доступ к чату (покупатель, продавец или админ)
        $isBuyer = ($order->user_id == $user->id);
        $isSeller = ($user->role_id == 2 && $order->items->contains(fn($item) => $item->product->user_id == $user->id));
        $isAdmin = ($user->role_id == 3);
        
        if (!$isBuyer && !$isSeller && !$isAdmin) {
            abort(403, 'Нет доступа к чату');
        }
        
        // Определяем собеседника
        if ($isBuyer) {
            // Покупатель общается с продавцом (первым продавцом в заказе)
            $sellerId = $order->items->first()->product->user_id;
            $otherUser = \App\Models\User::find($sellerId);
        } else {
            // Продавец или админ общается с покупателем
            $otherUser = $order->user;
        }
        
        // Получаем сообщения
        $messages = Message::where('order_id', $order->id)
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Отмечаем входящие сообщения как прочитанные
        Message::where('order_id', $order->id)
            ->where('to_user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return view('chat.index', compact('order', 'messages', 'otherUser'));
    }
    
    public function send(Request $request, Order $order)
    {
        $request->validate([
            'message' => 'required|string|max:5000'
        ]);
        
        $user = Auth::user();
        
        // Определяем получателя
        $isBuyer = ($order->user_id == $user->id);
        
        if ($isBuyer) {
            // Покупатель пишет продавцу
            $sellerId = $order->items->first()->product->user_id;
            $toUserId = $sellerId;
        } else {
            // Продавец или админ пишет покупателю
            $toUserId = $order->user_id;
        }
        
        $message = Message::create([
            'order_id' => $order->id,
            'from_user_id' => $user->id,
            'to_user_id' => $toUserId,
            'message' => $request->message,
            'is_read' => false,
        ]);
        
        // Создаём уведомление для получателя
        \App\Models\Notification::create([
            'user_id' => $toUserId,
            'order_id' => $order->id,
            'type' => 'message',
            'title' => 'Новое сообщение в чате 💬',
            'message' => "Пользователь {$user->name} написал вам сообщение по заказу №{$order->order_number}",
            'is_read' => false,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'from_user_id' => $message->from_user_id,
                'from_user_name' => $user->name,
                'message' => $message->message,
                'created_at' => $message->created_at->format('H:i'),
                'is_mine' => true,
            ]
        ]);
    }
    
    public function getMessages(Order $order)
    {
        $user = Auth::user();
        
        $messages = Message::where('order_id', $order->id)
            ->with('fromUser')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($message) use ($user) {
                return [
                    'id' => $message->id,
                    'from_user_id' => $message->from_user_id,
                    'from_user_name' => $message->fromUser->name,
                    'message' => $message->message,
                    'created_at' => $message->created_at->format('H:i'),
                    'is_mine' => ($message->from_user_id == $user->id),
                ];
            });
        
        // Отмечаем входящие как прочитанные
        Message::where('order_id', $order->id)
            ->where('to_user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return response()->json(['messages' => $messages]);
    }
    
    public function getUnreadCount()
    {
        $count = Message::where('to_user_id', Auth::id())
            ->where('is_read', false)
            ->count();
        
        return response()->json(['unread_count' => $count]);
    }
}