<?php

namespace App\Http\Controllers;

use App\Models\Ewallet;
use App\Models\Frame;
use App\Models\Order;
use App\Models\PhotoboothBooking;
use App\Models\Product;
use App\Models\Review;
use App\Models\Sticker;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    /**
     * Return complete state for client synchronization
     */
    public function state()
    {
        $products = Product::all();
        $ewallet = Ewallet::firstOrCreate(['id' => 1], ['balance' => 0, 'transactions' => []]);
        $reviews = Review::orderBy('date', 'desc')->get();
        $frames = Frame::orderBy('created_at', 'desc')->get();
        $stickers = Sticker::orderBy('created_at', 'desc')->get();
        $user = Auth::user();
        $bookingsQuery = PhotoboothBooking::orderBy('date', 'desc');
        if (! $user) {
            $bookings = collect();
        } elseif (! $user->isAdmin()) {
            $bookingsQuery->where(function ($query) use ($user) {
                $query->where('user_id', $user?->id)
                    ->orWhere('email', $user?->email);
            });
            $bookings = $bookingsQuery->get();
        } else {
            $bookings = $bookingsQuery->get();
        }
        $wishlist = [];
        if ($user) {
            $wishlist[$user->email] = Wishlist::where('email', $user->email)->pluck('product_id')->toArray();
        }

        return response()->json([
            'products' => $products,
            'orders' => $user?->isAdmin() ? Order::orderBy('created_at', 'desc')->get() : [],
            'users' => $user?->isAdmin() ? User::where('role', '!=', 'admin')->orderBy('created_at', 'desc')->get() : [],
            'ewallet' => $ewallet,
            'reviews' => $reviews,
            'frames' => $frames,
            'stickers' => $stickers,
            'bookings' => $bookings,
            'wishlist' => $wishlist,
            'user' => $user,
        ]);
    }

    public function getProducts()
    {
        return response()->json(Product::all());
    }

    public function getProduct($id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    public function getReviews()
    {
        return response()->json(Review::orderBy('date', 'desc')->get());
    }

    public function getOrders()
    {
        $user = Auth::user();
        if ($user && $user->isAdmin()) {
            return response()->json(Order::orderBy('created_at', 'desc')->get());
        } elseif ($user) {
            return response()->json(Order::where('email', $user->email)->orWhere('user_id', $user->id)->orderBy('created_at', 'desc')->get());
        }

        return response()->json([]);
    }

    public function getBookings()
    {
        $query = PhotoboothBooking::query()
            ->select(['id', 'date', 'time', 'status'])
            ->orderBy('date', 'desc');

        $user = Auth::user();
        if (! $user) {
            return response()->json([]);
        }
        if (! $user || ! $user->isAdmin()) {
            $query->where(function ($bookingQuery) use ($user) {
                $bookingQuery->where('user_id', $user?->id)
                    ->orWhere('email', $user?->email);
            });
        }

        return response()->json($query->get());
    }

    public function getFrames()
    {
        return response()->json(Frame::all());
    }

    public function getStickers()
    {
        return response()->json(Sticker::all());
    }
}
