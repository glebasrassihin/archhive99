<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Notification;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }
        
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('order.checkout', compact('cartItems', 'total'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
            'payment_method' => 'required|in:cash,card',
        ]);
        
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }
        
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        
        // Создаём заказ
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'total_amount' => $total,
            'status' => 'pending',
            'shipping_address' => $request->shipping_address,
            'phone' => $request->phone,
            'payment_method' => $request->payment_method,
            'comment' => $request->comment,
        ]);
        
        // Создаём позиции заказа и собираем уникальных продавцов
        $sellerIds = [];
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
            
            $sellerIds[] = $item->product->user_id;
        }
        
        $sellerIds = array_unique($sellerIds);
        
        // Очищаем корзину
        Cart::where('user_id', Auth::id())->delete();
        
        // Отправляем уведомления
        $this->sendNotifications($order, $cartItems, $sellerIds, $total);
        
        return redirect()->route('orders.show', $order)->with('success', 'Заказ оформлен!');
    }
    
    protected function sendNotifications($order, $cartItems, $sellerIds, $total)
    {
        $buyer = Auth::user();
        
        // Уведомление для каждого продавца
        foreach ($sellerIds as $sellerId) {
            $seller = User::find($sellerId);
            if ($seller && $seller->role_id == 2) {
                $sellerProducts = [];
                $sellerTotal = 0;
                foreach ($cartItems as $item) {
                    if ($item->product->user_id == $sellerId) {
                        $sellerProducts[] = "{$item->product->name} x {$item->quantity}";
                        $sellerTotal += $item->product->price * $item->quantity;
                    }
                }
                
                $sellerProductsList = implode(", ", $sellerProducts);
                
                Notification::create([
                    'user_id' => $sellerId,
                    'order_id' => $order->id,
                    'type' => 'seller',
                    'title' => 'Новый заказ! 🛍️',
                    'message' => "Покупатель {$buyer->name} оформил заказ №{$order->order_number}.\n\n" .
                                 "Ваши товары: {$sellerProductsList}\n" .
                                 "Сумма: " . number_format($sellerTotal, 0, ',', ' ') . " ₽\n\n" .
                                 "Адрес доставки: {$order->shipping_address}\n" .
                                 "Телефон: {$order->phone}",
                    'is_read' => false,
                ]);
            }
        }
        
        // Уведомление для администратора
        $admins = User::where('role_id', 3)->get();
        
        $allProductsList = '';
        foreach ($cartItems as $item) {
            $allProductsList .= "• {$item->product->name} x {$item->quantity} = " . number_format($item->product->price * $item->quantity, 0, ',', ' ') . " ₽\n";
        }
        
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'order_id' => $order->id,
                'type' => 'admin',
                'title' => 'Новый заказ на сайте! 📦',
                'message' => "Покупатель: {$buyer->name} ({$buyer->email})\n" .
                             "Номер заказа: {$order->order_number}\n" .
                             "Сумма заказа: " . number_format($total, 0, ',', ' ') . " ₽\n\n" .
                             "Состав заказа:\n{$allProductsList}\n" .
                             "Адрес доставки: {$order->shipping_address}\n" .
                             "Телефон: {$order->phone}\n" .
                             "Способ оплаты: " . ($order->payment_method == 'cash' ? 'Наличные при получении' : 'Картой при получении'),
                'is_read' => false,
            ]);
        }
    }
    
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role_id == 3) {
            // Администратор видит все заказы
            $orders = Order::latest()->paginate(10);
        } elseif ($user->role_id == 2) {
            // Продавец видит заказы, содержащие его товары
            $orders = Order::whereHas('items.product', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->latest()->paginate(10);
        } else {
            // Покупатель видит только свои заказы
            $orders = Order::where('user_id', $user->id)->latest()->paginate(10);
        }
        
        return view('order.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        $user = Auth::user();
        
        // Администратор видит любой заказ
        if ($user->role_id == 3) {
            return view('order.show', compact('order'));
        }
        
        // Продавец видит только заказы, содержащие его товары
        if ($user->role_id == 2) {
            $hasSellerProducts = $order->items->contains(function ($item) use ($user) {
                return $item->product->user_id == $user->id;
            });
            
            if ($hasSellerProducts) {
                return view('order.show', compact('order'));
            }
        }
        
        // Покупатель видит только свои заказы
        if ($order->user_id == $user->id) {
            return view('order.show', compact('order'));
        }
        
        abort(403, 'Нет доступа к этому заказу');
    }
    
    public function getNotifications()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();
        
        $unreadCount = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }
    
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();
        
        if ($notification) {
            $notification->update(['is_read' => true]);
        }
        
        return response()->json(['success' => true]);
    }
    
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }

    public function addComment(Request $request, Order $order)
{
    $user = Auth::user();
    if ($order->user_id != $user->id) {
        abort(403, 'Только покупатель может добавить комментарий');
    }
    
    $request->validate([
        'comment' => 'nullable|string|max:1000'
    ]);
    
    $order->update([
        'comment' => $request->comment
    ]);
    $sellerIds = $order->items->pluck('product.user_id')->unique();
    foreach ($sellerIds as $sellerId) {
        \App\Models\Notification::create([
            'user_id' => $sellerId,
            'order_id' => $order->id,
            'type' => 'comment',
            'title' => 'Новый комментарий к заказу! 💬',
            'message' => "Покупатель {$user->name} добавил комментарий к заказу №{$order->order_number}:\n\n\"{$request->comment}\"",
            'is_read' => false,
        ]);
    }
    
    return redirect()->back()->with('success', 'Комментарий сохранён');
}
}