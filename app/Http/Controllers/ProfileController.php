<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            // Provide demo user or redirect to login
            $user = User::where('role', 'user')->first() ?? new User([
                'name' => 'Pengguna Demo',
                'email' => 'user@czenshop.com',
                'phone' => '08123456789',
                'address' => 'Jl. Mawar No. 12, Malang',
            ]);
        }

        $orders = Order::where('email', $user->email)
            ->orWhere('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $wishlists = Wishlist::with('product')
            ->where('email', $user->email)
            ->orWhere('user_id', $user->id)
            ->get();

        $reviews = Review::where('email', $user->email)
            ->orWhere('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('profile', compact('user', 'orders', 'wishlists', 'reviews'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['ok' => false, 'msg' => 'Silakan login terlebih dahulu.'], 401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'picture' => 'nullable|string',
        ]);

        $user->update($validated);

        return response()->json([
            'ok' => true,
            'user' => $user,
            'message' => 'Profil berhasil diperbarui!',
        ]);
    }

    public function toggleWishlist(Request $request)
    {
        $user = Auth::user();
        $email = $user ? $user->email : $request->input('email');
        $productId = $request->input('product_id');

        if (!$email || !$productId) {
            return response()->json(['ok' => false, 'msg' => 'Data tidak lengkap.'], 422);
        }

        $existing = Wishlist::where('email', $email)->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            $has = false;
        } else {
            Wishlist::create([
                'user_id' => $user ? $user->id : null,
                'email' => $email,
                'product_id' => $productId,
            ]);
            $has = true;
        }

        $wishlistIds = Wishlist::where('email', $email)->pluck('product_id')->toArray();

        return response()->json([
            'ok' => true,
            'has' => $has,
            'wishlist' => $wishlistIds,
        ]);
    }

    public function addReview(Request $request)
    {
        $user = Auth::user();
        $name = $user ? $user->name : $request->input('name', 'Pelanggan');
        $email = $user ? $user->email : $request->input('email');
        $rating = (int)$request->input('rating', 5);
        $text = trim($request->input('text', ''));

        if (empty($text)) {
            return response()->json(['ok' => false, 'msg' => 'Tulis ulasan Anda terlebih dahulu.'], 422);
        }

        $reviewId = 'rev-' . strtoupper(dechex(time())) . rand(10, 99);

        $review = Review::create([
            'id' => $reviewId,
            'user_id' => $user ? $user->id : null,
            'name' => $name,
            'email' => $email,
            'rating' => max(1, min(5, $rating)),
            'text' => $text,
            'date' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'review' => $review,
            'message' => 'Ulasan berhasil dikirim!',
        ]);
    }

    public function deleteReview($id)
    {
        $review = Review::find($id);
        if ($review) {
            $review->delete();
        }
        return response()->json(['ok' => true]);
    }
}
