<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $orders = Order::where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('customer_email', $user->email);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('frontend.user.dashboard', compact('user', 'orders'));
    }

    public function orderDetail($id)
    {
        $user = Auth::user();
        $order = Order::where('id', $id)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('customer_email', $user->email);
            })
            ->firstOrFail();

        $order->load('orderItems.product');

        return view('frontend.user.order-detail', compact('order'));
    }

    public function profile()
    {
        $user = Auth::user();

        $recentOrders = Order::where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('customer_email', $user->email);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.user.profile', compact('user', 'recentOrders'));
    }

    public function edit()
    {
        $user = Auth::user();

        return view('frontend.user.edit-profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.Auth::id(),
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date',
            'avatar_file' => 'nullable|image|max:2048',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->bio = $request->bio;
        $user->address = $request->address;
        $user->city = $request->city;
        $user->country = $request->country;
        $user->gender = $request->gender;
        $user->birth_date = $request->birth_date;

        if ($request->hasFile('avatar_file')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar_file')->store('avatars', 'public');
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar_file' => 'required|image|max:2048',
        ]);

        $user = Auth::user();
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->avatar = $request->file('avatar_file')->store('avatars', 'public');
        $user->save();

        $avatarUrl = asset('storage/'.$user->avatar);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'avatar' => $avatarUrl,
                'message' => 'Avatar updated successfully',
            ]);
        }

        return back()->with('success', 'Avatar updated successfully');
    }
}
