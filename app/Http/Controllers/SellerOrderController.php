<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Enums\SellerStatusEnum;
use App\Models\Order;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SellerOrderController extends Controller implements HasMiddleware
{
    /**
     * Same gate as the product panel: only users of an approved store get in.
     *
     * @return list<Closure>
     */
    public static function middleware(): array
    {
        return SellerProductController::middleware();
    }

    public function index(): View
    {
        $storeIds = $this->approvedStoreIds();

        return view('modules.sellers.orders', [
            'orders' => Order::query()
                ->whereIn('status', $this->visibleStatuses())
                ->whereHas('items', fn ($query) => $query->whereIn('seller_id', $storeIds))
                ->with(['items' => fn ($query) => $query->whereIn('seller_id', $storeIds)])
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function show(Order $order): View|RedirectResponse
    {
        $storeIds = $this->approvedStoreIds();

        $order->load(['items' => fn ($query) => $query->whereIn('seller_id', $storeIds)->with('seller'), 'statusHistories']);

        if ($order->items->isEmpty() || ! in_array($order->status, $this->visibleStatuses(), true)) {
            return redirect()
                ->route('my-store.orders.index')
                ->with('warning', trans('This order does not belong to your store.'));
        }

        return view('modules.sellers.order', [
            'order' => $order,
        ]);
    }

    /**
     * @return Collection<int, int>
     */
    private function approvedStoreIds(): Collection
    {
        return Auth::user()->sellers()->where('status', SellerStatusEnum::APPROVED->value)->pluck('sellers.id');
    }

    /**
     * Unpaid orders stay hidden from sellers; a paid order that was cancelled later stays visible.
     *
     * @return list<OrderStatusEnum>
     */
    private function visibleStatuses(): array
    {
        return array_values(array_filter(OrderStatusEnum::cases(), fn (OrderStatusEnum $status): bool => $status !== OrderStatusEnum::PENDING_PAYMENT));
    }
}
