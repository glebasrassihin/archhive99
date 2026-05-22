<?php

namespace App\Http\Controllers;

use App\Models\SellerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerRequestController extends Controller
{
    public function create()
    {
        $existingRequest = SellerRequest::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->first();
            
        if ($existingRequest) {
            return redirect()->route('home')->with('error', 'Вы уже подали заявку на продавца');
        }
        
        return view('seller.request');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'passport_number' => 'nullable|string|max:50',
            'instagram' => 'nullable|string|max:100',
            'telegram' => 'nullable|string|max:100',
            'experience' => 'nullable|string',
            'reason' => 'nullable|string',
        ]);
        
        SellerRequest::create([
            'user_id' => Auth::id(),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'passport_number' => $request->passport_number,
            'instagram' => $request->instagram,
            'telegram' => $request->telegram,
            'experience' => $request->experience,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);
        
        return redirect()->route('home')->with('success', 'Заявка отправлена на рассмотрение. Мы свяжемся с вами.');
    }
}