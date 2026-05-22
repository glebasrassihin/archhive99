<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
    
    public function becomeSeller(Request $request): RedirectResponse
    {
        $user = $request->user();
        
        if ($user->role && $user->role->name !== 'seller') {
            $sellerRole = \App\Models\Role::where('name', 'seller')->first();
            if ($sellerRole) {
                $user->update(['role_id' => $sellerRole->id]);
                return redirect()->back()->with('status', 'Теперь вы продавец!');
            }
        }
        
        return redirect()->back()->with('error', 'Не удалось сменить роль');
    }

    public function orders()
    {
    $orders = \App\Models\Order::where('user_id', auth()->id())
        ->with('items.product')
        ->latest()
        ->get();
    
    return view('profile.orders', compact('orders'));
    }
}
