<?php

namespace App\Http\Controllers;

use App\Models\Ewallet;
use App\Models\Frame;
use App\Models\Order;
use App\Models\PhotoboothBooking;
use App\Models\PhotoboothResult;
use App\Models\Product;
use App\Models\Sticker;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();
        $orders = Order::orderBy('created_at', 'desc')->get();
        $users = User::where('role', '!=', 'admin')->orderBy('created_at', 'desc')->get();
        $frames = Frame::orderBy('created_at', 'desc')->get();
        $stickers = Sticker::orderBy('created_at', 'desc')->get();
        $bookings = PhotoboothBooking::orderBy('created_at', 'desc')->get();
        $photoboothResults = PhotoboothResult::query()
            ->select(['id', 'title', 'created_at'])
            ->orderByDesc('created_at')
            ->get();
        $wallet = Ewallet::firstOrCreate(['id' => 1], ['balance' => 0, 'transactions' => []]);

        $totalRevenue = $orders->where('status', '!=', 'Cancelled')->sum('total');

        return view('admin', compact(
            'products',
            'orders',
            'users',
            'frames',
            'stickers',
            'bookings',
            'photoboothResults',
            'wallet',
            'totalRevenue'
        ));
    }

    // --- Product CRUD ---
    public function addProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer',
            'detail' => 'nullable|string',
            'weight' => 'nullable|string',
            'dimension' => 'nullable|string',
            'color' => 'nullable|string',
            'appearance' => 'nullable|string',
            'material' => 'nullable|string',
            'img' => 'nullable|string',
            'images' => 'nullable|array',
            'colors' => 'nullable|array',
            'stocks' => 'nullable|array',
            'solds' => 'nullable|array',
        ]);

        $colors = $validated['colors'] ?? ['Putih', 'Hitam', 'Merah', 'Biru'];
        $stocks = $validated['stocks'] ?? [];
        $solds = $validated['solds'] ?? [];

        foreach ($colors as $c) {
            if (! isset($stocks[$c])) {
                $stocks[$c] = 20;
            }
            if (! isset($solds[$c])) {
                $solds[$c] = 0;
            }
        }

        $product = Product::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'detail' => $validated['detail'] ?? 'Dibuat secara HANDMADE dengan bahan berkualitas tinggi.',
            'weight' => $validated['weight'] ?? '400g',
            'dimension' => $validated['dimension'] ?? '10cm x 5cm',
            'color' => $validated['color'] ?? 'Multi-warna',
            'appearance' => $validated['appearance'] ?? 'Glossy finish',
            'material' => $validated['material'] ?? 'Keramik porselen grade A',
            'img' => $validated['img'] ?? '1',
            'images' => $validated['images'] ?? null,
            'colors' => $colors,
            'stocks' => $stocks,
            'solds' => $solds,
        ]);

        return response()->json(['ok' => true, 'product' => $product]);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer',
            'detail' => 'nullable|string',
            'weight' => 'nullable|string',
            'dimension' => 'nullable|string',
            'color' => 'nullable|string',
            'appearance' => 'nullable|string',
            'material' => 'nullable|string',
            'img' => 'nullable|string',
            'images' => 'nullable|array',
            'colors' => 'nullable|array',
            'stocks' => 'nullable|array',
            'solds' => 'nullable|array',
        ]);

        $product->update($validated);

        return response()->json(['ok' => true, 'product' => $product]);
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['ok' => true]);
    }

    // --- Orders Management ---
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->input('status', 'Paid');
        $order->save();

        return response()->json(['ok' => true, 'order' => $order]);
    }

    public function deleteOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['ok' => true]);
    }

    // --- Users Management ---
    public function toggleUserBlock($id)
    {
        $user = User::findOrFail($id);
        $user->blocked = ! $user->blocked;
        $user->save();

        return response()->json(['ok' => true, 'user' => $user]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->role === 'admin') {
            return response()->json(['ok' => false, 'msg' => 'Tidak dapat menghapus admin utama.'], 403);
        }
        $user->delete();

        return response()->json(['ok' => true]);
    }

    // --- Frame Templates ---
    public function addFrame(Request $request)
    {
        $request->merge([
            'border_color' => $request->input('border_color', $request->input('borderColor')),
            'slot_w' => $request->input('slot_w', $request->input('slotW')),
            'slot_h' => $request->input('slot_h', $request->input('slotH')),
            'pad_x' => $request->input('pad_x', $request->input('padX')),
            'pad_y' => $request->input('pad_y', $request->input('padY')),
            'canvas_w' => $request->input('canvas_w', $request->input('canvasW')),
            'canvas_h' => $request->input('canvas_h', $request->input('canvasH')),
        ]);
        $validated = $request->validate([
            'name' => 'required|string',
            'theme' => 'nullable|string',
            'layout' => 'nullable|string',
            'border_color' => 'nullable|string',
            'slot_w' => 'nullable|integer',
            'slot_h' => 'nullable|integer',
            'pad_x' => 'nullable|integer',
            'pad_y' => 'nullable|integer',
            'gap' => 'nullable|integer',
            'cols' => 'nullable|integer',
            'rows' => 'nullable|integer',
            'slots' => 'nullable|integer',
            'canvas_w' => 'nullable|integer',
            'canvas_h' => 'nullable|integer',
            'url' => 'nullable|string',
            'img' => 'nullable|string',
        ]);

        $url = $validated['url'] ?? ($validated['img'] ?? '');
        if (! $url) {
            return response()->json(['ok' => false, 'msg' => 'Gambar template wajib diisi.'], 422);
        }

        $id = $request->input('id') ?: ('frm-'.strtoupper(dechex(time())).rand(10, 99));

        $frame = Frame::updateOrCreate(
            ['id' => $id],
            [
                'name' => $validated['name'],
                'theme' => $validated['theme'] ?? 'custom',
                'layout' => $validated['layout'] ?? 'custom',
                'border_color' => $validated['border_color'] ?? '#444444',
                'slot_w' => $validated['slot_w'] ?? 600,
                'slot_h' => $validated['slot_h'] ?? 180,
                'pad_x' => $validated['pad_x'] ?? 100,
                'pad_y' => $validated['pad_y'] ?? 80,
                'gap' => $validated['gap'] ?? 14,
                'cols' => $validated['cols'] ?? 1,
                'rows' => $validated['rows'] ?? 4,
                'slots' => $validated['slots'] ?? 4,
                'canvas_w' => $validated['canvas_w'] ?? 800,
                'canvas_h' => $validated['canvas_h'] ?? 1000,
                'url' => $url,
            ]
        );

        return response()->json(['ok' => true, 'frame' => $frame]);
    }

    public function deleteFrame($id)
    {
        $frame = Frame::findOrFail($id);
        $frame->delete();

        return response()->json(['ok' => true]);
    }

    // --- Stickers ---
    public function addSticker(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'url' => 'nullable|string',
            'img' => 'nullable|string',
        ]);

        $url = $validated['url'] ?? ($validated['img'] ?? '');
        if (! $url) {
            return response()->json(['ok' => false, 'msg' => 'Gambar stiker wajib diisi.'], 422);
        }

        $id = $request->input('id') ?: ('stk-'.strtoupper(dechex(time())).rand(10, 99));

        $sticker = Sticker::updateOrCreate(
            ['id' => $id],
            [
                'name' => $validated['name'],
                'url' => $url,
            ]
        );

        return response()->json(['ok' => true, 'sticker' => $sticker]);
    }

    public function deleteSticker($id)
    {
        $sticker = Sticker::findOrFail($id);
        $sticker->delete();

        return response()->json(['ok' => true]);
    }

    // --- Photobooth Bookings ---
    public function updateBookingStatus(Request $request, $id)
    {
        $booking = PhotoboothBooking::findOrFail($id);
        if ($request->has('status')) {
            $booking->status = $request->input('status');
        }
        if ($request->has('date')) {
            $booking->date = $request->input('date');
        }
        if ($request->has('time')) {
            $booking->time = $request->input('time');
        }
        $booking->save();

        return response()->json(['ok' => true, 'booking' => $booking]);
    }

    public function deleteBooking($id)
    {
        $booking = PhotoboothBooking::findOrFail($id);
        $booking->delete();

        return response()->json(['ok' => true]);
    }
}
