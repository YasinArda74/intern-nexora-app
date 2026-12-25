<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = OrderStatusEnum::tryFrom((string) $request->query('status'));

        return view('modules.orders.index', [
            'orders' => Order::query()
                ->with('user')
                ->withCount('items')
                ->when($status, fn ($query) => $query->where('status', $status))
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString(),
            'currentStatus' => $status,
            'statusCounts' => Order::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.seller', 'statusHistories.changedBy']);

        return view('modules.orders.show', [
            'order' => $order,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $status = OrderStatusEnum::from($request->validated('status'));

        if ($status === OrderStatusEnum::CANCELLED) {
            if (! $order->cancel(Auth::user(), $request->validated('reason'), $request->ip())) {
                return redirect()
                    ->route('management.orders.show', $order)
                    ->with('error', trans('The refund could not be completed, the order was not cancelled.'));
            }
        } else {
            $order->transitionTo($status, Auth::user(), $request->validated('reason'));
        }

        return redirect()
            ->route('management.orders.show', $order)
            ->with('status', trans('Order status has been updated!'));
    }
}
