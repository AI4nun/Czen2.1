<?php

namespace App\Http\Controllers;

use App\Models\Ewallet;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function details()
    {
        return view('auth_checkout');
    }

    public function shipping()
    {
        return view('shipping');
    }

    public function payment()
    {
        return view('payment');
    }

    public function receipt()
    {
        return view('receipt');
    }

    public function processOrder(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|string|max:80',
            'contact' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'province' => 'nullable|string',
            'postal' => 'nullable|string',
            'shipping_method' => 'nullable|string',
            'shipping_cost' => 'nullable|integer',
            'payment_method' => 'nullable|string',
            'card_last' => 'nullable|string',
            'items' => 'required|array',
            'total' => 'required|integer',
        ]);

        $orderId = $validated['id'] ?? ('ORD-'.strtoupper((string) Str::ulid()));

        $order = DB::transaction(function () use ($validated, $orderId) {
            $order = Order::firstOrCreate(
                ['id' => $orderId],
                [
                    'user_id' => Auth::id() ?? null,
                    'email' => $validated['email'] ?? ($validated['contact'] ?? null),
                    'contact' => $validated['contact'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'first_name' => $validated['first_name'] ?? null,
                    'last_name' => $validated['last_name'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'province' => $validated['province'] ?? null,
                    'postal' => $validated['postal'] ?? null,
                    'shipping_method' => $validated['shipping_method'] ?? 'Standard Shipping',
                    'shipping_cost' => $validated['shipping_cost'] ?? 0,
                    'payment_method' => $validated['payment_method'] ?? 'Credit Card',
                    'card_last' => $validated['card_last'] ?? null,
                    'status' => 'Paid',
                    'items' => $validated['items'],
                    'subtotal' => max(0, $validated['total'] - ($validated['shipping_cost'] ?? 0)),
                    'total' => $validated['total'],
                ]
            );

            if (! $order->wasRecentlyCreated) {
                abort(409, 'Pesanan ini sudah pernah diproses.');
            }

            foreach ($validated['items'] as $item) {
                $productId = $item['id'] ?? null;
                $quantity = (int) ($item['qty'] ?? 1);
                $color = $item['color'] ?? '';

                if ($productId) {
                    $product = Product::find($productId);
                    if ($product) {
                        $stocks = is_array($product->stocks) ? $product->stocks : [];
                        $solds = is_array($product->solds) ? $product->solds : [];

                        if (isset($stocks[$color]) && $stocks[$color] !== null) {
                            $stocks[$color] = max(0, (int) $stocks[$color] - $quantity);
                        }

                        $solds[$color] = ((int) ($solds[$color] ?? 0)) + $quantity;

                        $product->stocks = $stocks;
                        $product->solds = $solds;
                        $product->save();
                    }
                }
            }

            $wallet = Ewallet::firstOrCreate(['id' => 1], ['balance' => 0, 'transactions' => []]);
            $transactions = is_array($wallet->transactions) ? $wallet->transactions : [];
            $transactions[] = [
                'id' => 'TRX-'.strtoupper((string) Str::ulid()),
                'amount' => $order->total,
                'method' => $order->payment_method,
                'date' => now()->toISOString(),
                'desc' => 'Order '.$order->id.' by '.($order->contact ?: $order->first_name),
            ];
            $wallet->balance += $order->total;
            $wallet->transactions = $transactions;
            $wallet->save();

            return $order;
        });

        return response()->json([
            'ok' => true,
            'order' => $order,
        ]);
    }
}
