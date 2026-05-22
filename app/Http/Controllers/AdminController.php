<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SellerRequest;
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

    public function reject($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => 'rejected']);
        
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
        
        return redirect()->back()->with('success', 'Роль пользователя обновлена');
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

public function rejectRequest($id)
{
    $request = SellerRequest::findOrFail($id);
    $request->update(['status' => 'rejected']);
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
}