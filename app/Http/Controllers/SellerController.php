<?php

namespace App\Http\Controllers;

use App\Enums\SellerStatusEnum;
use App\Http\Requests\UpdateSellerStatusRequest;
use App\Models\Seller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SellerController extends Controller
{
    public function index(Request $request): View
    {
        $status = SellerStatusEnum::tryFrom((string) $request->query('status'));

        return view('modules.sellers.index', [
            'sellers' => Seller::query()
                ->with('owners')
                ->when($status, fn ($query) => $query->where('status', $status))
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString(),
            'currentStatus' => $status,
            'statusCounts' => Seller::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    public function show(Seller $seller): View
    {
        $seller->load(['users', 'statusHistories.changedBy']);

        return view('modules.sellers.show', [
            'seller' => $seller,
        ]);
    }

    public function updateStatus(UpdateSellerStatusRequest $request, Seller $seller): RedirectResponse
    {
        $seller->transitionTo(
            SellerStatusEnum::from($request->validated('status')),
            Auth::user(),
            $request->validated('reason'),
        );

        return redirect()
            ->route('management.sellers.show', $seller)
            ->with('status', trans('Seller status has been updated!'));
    }
}
