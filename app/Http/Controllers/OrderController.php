<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Http\Requests\OrderRequest;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use LogicException;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Auth::user()->orders()
            ->withCount('items')
            ->orderByDesc('id')
            ->get();

        return view('profile', compact('orders'));
    }

    public function show(Order $order): View
    {
        // Başka kullanıcının siparişi yokmuş gibi davranılır
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        $order->load('items');

        return view('orders.show', compact('order'));
    }

    public function store(OrderRequest $request): RedirectResponse
    {
        $address = Address::query()->findOrFail($request->validated('address_id'));

        // Siparişe sadece sepette tutara giren satırlar girer
        $cartItems = CartItem::query()
            ->where('user_id', Auth::id())
            ->with('product')
            ->get()
            ->filter(fn (CartItem $cartItem) => $cartItem->unavailableReason() === null);

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('sepet')
                ->with('warning', trans('There are no purchasable items in your cart.'));
        }

        try {
            $order = DB::transaction(function () use ($address, $cartItems): Order {
                $order = Order::query()->create([
                    'user_id' => Auth::id(),
                    'status' => OrderStatusEnum::PLACED,
                    'total' => $cartItems->sum(fn (CartItem $cartItem) => $cartItem->lineTotal()),
                    'address_title' => $address->title,
                    'address_city' => $address->city,
                    'address_district' => $address->district,
                    'address_line' => $address->address_line,
                    'address_phone' => $address->phone,
                ]);

                foreach ($cartItems as $cartItem) {
                    // Stok yalnızca yetiyorsa düşer, yetmezse tüm transaction geri alınır
                    $decremented = Product::query()
                        ->whereKey($cartItem->product_id)
                        ->where('stock', '>=', $cartItem->quantity)
                        ->decrement('stock', $cartItem->quantity);

                    if ($decremented === 0) {
                        throw new LogicException(trans('Not enough stock for :name.', ['name' => $cartItem->product->name]));
                    }

                    $order->items()->create([
                        'product_id' => $cartItem->product_id,
                        'product_name' => $cartItem->product->name,
                        'unit_price' => $cartItem->product->price,
                        'quantity' => $cartItem->quantity,
                    ]);
                }

                CartItem::query()->whereKey($cartItems->modelKeys())->delete();

                return $order;
            });
        } catch (LogicException $exception) {
            return redirect()
                ->route('sepet')
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('status', trans('Your order has been placed!'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        if ($order->status !== OrderStatusEnum::PLACED) {
            return redirect()
                ->back()
                ->with('warning', trans('Only placed orders can be cancelled.'));
        }

        DB::transaction(function () use ($order): void {
            // Durum koşullu güncellenir, iki kez iptal edilip stok iki kez geri yazılmaz
            $cancelled = Order::query()
                ->whereKey($order->id)
                ->where('status', OrderStatusEnum::PLACED)
                ->update(['status' => OrderStatusEnum::CANCELLED]);

            if ($cancelled === 0) {
                return;
            }

            foreach ($order->items as $item) {
                if ($item->product_id !== null) {
                    Product::withTrashed()->whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }
        });

        return redirect()
            ->back()
            ->with('status', trans('Your order has been cancelled.'));
    }
}
