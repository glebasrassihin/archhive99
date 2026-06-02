<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SellerRequest;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function products()
    {
        $pendingProducts = Product::where('status', 'pending')
            ->with('user', 'category')
            ->latest()
            ->paginate(20);
        
        $approvedProducts = Product::where('status', 'approved')
            ->with('user')
            ->latest()
            ->paginate(20);
        
        return view('admin.products', compact('pendingProducts', 'approvedProducts'));
    }

    public function approve($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => 'approved']);
        
        return redirect()->back()->with('success', 'Товар одобрен');
    }

    public function reject(Request $request, $id)
{
    $request->validate([
        'rejection_reason' => 'required|string|max:500'
    ]);
    
    $product = Product::findOrFail($id);
    $product->update([
        'status' => 'rejected',
        'rejection_reason' => $request->rejection_reason
    ]);
    
    return redirect()->back()->with('success', 'Товар отклонён');
}

    public function users()
{
    $users = User::with('role')->paginate(20);
    return view('admin.users', compact('users'));
}

public function updateRole(Request $request, $id)
{
    $user = User::findOrFail($id);
    $request->validate([
        'role_id' => 'required|exists:roles,id'
    ]);
    
    $user->update(['role_id' => $request->role_id]);
    
    return redirect()->back()->with('success', 'Роль пользователя изменена');
}

public function destroyUser($id)
{
    $user = User::findOrFail($id);
    if ($user->id == auth()->id()) {
        return redirect()->back()->with('error', 'Нельзя удалить свой аккаунт');
    }
    
    $user->delete();
    
    return redirect()->back()->with('success', 'Пользователь удалён');
}

    public function sellerRequests()
{
    $requests = SellerRequest::with('user')->latest()->get();
    return view('admin.seller-requests', compact('requests'));
}

public function approveRequest($id)
{
    $request = SellerRequest::findOrFail($id);
    $request->update(['status' => 'approved']);
    $request->user->update(['role_id' => 2]);
    return redirect()->back()->with('success', 'Продавец одобрен');
}

public function rejectRequest(Request $request, $id)
{
    $request->validate([
        'admin_comment' => 'required|string|max:500'
    ]);
    
    $sellerRequest = SellerRequest::findOrFail($id);
    $sellerRequest->update([
        'status' => 'rejected',
        'admin_comment' => $request->admin_comment
    ]);
    
    return redirect()->back()->with('success', 'Заявка отклонена');
}

public function destroy($id)
{
    $product = Product::findOrFail($id);
    
    foreach ($product->images as $image) {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
    }
    
    $product->delete();
    
    return redirect()->back()->with('success', 'Товар удалён');
}

public function orders()
{
    $orders = Order::with('user')->latest()->paginate(20);
    return view('admin.orders', compact('orders'));
}

public function updateOrderStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,paid,shipped,completed,cancelled'
    ]);
    
    $order = Order::findOrFail($id);
    $order->update(['status' => $request->status]);
    
    return redirect()->back()->with('success', 'Статус заказа обновлён');
}

public function dashboard()
{
    $totalUsers = User::count();
    $totalProducts = Product::where('status', 'approved')->count();
    $pendingProducts = Product::where('status', 'pending')->count();
    $totalOrders = Order::count();
    $totalRevenue = Order::sum('total_amount');
    
    return view('admin.dashboard', compact(
        'totalUsers', 'totalProducts', 'pendingProducts', 
        'totalOrders', 'totalRevenue'
    ));
}
}