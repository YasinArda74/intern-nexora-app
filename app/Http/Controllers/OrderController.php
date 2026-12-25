<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Http\Requests\OrderRequest;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Services\IyzicoPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use LogicException;
use RuntimeException;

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

    public function show(Request $request, Order $order): View
    {
        // Başka kullanıcının siparişi yokmuş gibi davranılır
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        // Ödeme dönüşü oturumsuz geldiği için sonuç flash yerine query string ile taşınır
        match ($request->query('payment')) {
            'success' => session()->now('status', trans('Your payment was received and your order has been placed!')),
            'failed' => session()->now('error', trans('Your payment could not be completed. You can try again.')),
            default => null,
        };

        $order->load(['items', 'statusHistories']);

        return view('orders.show', compact('order'));
    }

    public function store(OrderRequest $request, IyzicoPayment $payment): RedirectResponse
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
                    'status' => OrderStatusEnum::PENDING_PAYMENT,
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
                        'seller_id' => $cartItem->product->seller_id,
                        'product_name' => $cartItem->product->name,
                        'unit_price' => $cartItem->product->price,
                        'quantity' => $cartItem->quantity,
                    ]);
                }

                $order->statusHistories()->create([
                    'from_status' => null,
                    'to_status' => OrderStatusEnum::PENDING_PAYMENT,
                    'changed_by' => Auth::id(),
                ]);

                // Sepet ödeme onaylanınca boşaltılır, ödeme yarıda kalırsa kullanıcı sepetini kaybetmez
                return $order;
            });
        } catch (LogicException $exception) {
            return redirect()
                ->route('sepet')
                ->with('error', $exception->getMessage());
        }

        try {
            return redirect()->away($payment->initialize($order, (string) $request->ip()));
        } catch (RuntimeException) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', trans('The payment page could not be opened. Please try again.'));
        }
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        if (! $order->status->isCancellableByCustomer()) {
            return redirect()
                ->back()
                ->with('warning', trans('This order can no longer be cancelled.'));
        }

        if (! $order->cancel(Auth::user(), null, $request->ip())) {
            return redirect()
                ->back()
                ->with('error', trans('The refund could not be completed. Please contact us.'));
        }

        return redirect()
            ->back()
            ->with('status', trans('Your order has been cancelled.'));
    }
}
