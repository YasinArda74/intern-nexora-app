<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use App\Services\IyzicoPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use LogicException;
use RuntimeException;

class PaymentController extends Controller
{
    /**
     * Open the iyzico payment page again for an order that is still waiting for payment.
     */
    public function pay(Request $request, Order $order, IyzicoPayment $payment): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }

        if ($order->status !== OrderStatusEnum::PENDING_PAYMENT) {
            return redirect()
                ->route('orders.show', $order)
                ->with('warning', trans('This order is not waiting for payment.'));
        }

        try {
            return redirect()->away($payment->initialize($order, (string) $request->ip()));
        } catch (RuntimeException) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', trans('The payment page could not be opened. Please try again.'));
        }
    }

    /**
     * iyzico posts the checkout form token here. The request comes from iyzico's domain without the user's session,
     * so the order is found by its token and the result is confirmed with iyzico instead of trusting the request.
     */
    public function callback(Request $request, IyzicoPayment $payment): RedirectResponse
    {
        $order = Order::query()
            ->where('payment_token', (string) $request->input('token'))
            ->whereNotNull('payment_token')
            ->first();

        if ($order === null) {
            return redirect()->route('home');
        }

        if ($order->status !== OrderStatusEnum::PENDING_PAYMENT) {
            // Ödeme süresi dolup sipariş iptal edildikten sonra para çekildiyse geri verilir
            if ($order->status === OrderStatusEnum::CANCELLED && $order->payment_id === null && $payment->confirm($order, $order->payment_token)) {
                $payment->refund($order, $request->ip());
            }

            return redirect()->route('orders.show', [$order, 'payment' => $order->status->isPaid() ? 'success' : 'failed']);
        }

        if (! $payment->confirm($order, $order->payment_token)) {
            return redirect()->route('orders.show', [$order, 'payment' => 'failed']);
        }

        try {
            $order->transitionTo(OrderStatusEnum::PLACED, $order->user);
        } catch (LogicException) {
            // Aynı token iki kez geldiyse ilk istek siparişi zaten işlemiştir
            return redirect()->route('orders.show', [$order, 'payment' => $order->refresh()->status->isPaid() ? 'success' : 'failed']);
        }

        $order->user->cartItems()
            ->whereIn('product_id', $order->items()->whereNotNull('product_id')->pluck('product_id'))
            ->delete();

        return redirect()->route('orders.show', [$order, 'payment' => 'success']);
    }
}
