<?php

namespace App\Http\Controllers;

use App\Enums\SellerStatusEnum;
use App\Enums\SellerUserRoleEnum;
use App\Http\Requests\SellerApplicationRequest;
use App\Models\Seller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SellerApplicationController extends Controller
{
    public function create(): View
    {
        $seller = Auth::user()->ownedSeller();

        return view('modules.sellers.apply', [
            'seller' => $seller ?? new Seller,
            'latestReason' => $seller?->statusHistories()->value('reason'),
        ]);
    }

    public function store(SellerApplicationRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $seller = $user->ownedSeller();

        if ($seller !== null && $seller->status !== SellerStatusEnum::REJECTED) {
            return redirect()
                ->route('seller-application.create')
                ->with('warning', trans('You already have a seller application.'));
        }

        DB::transaction(function () use ($request, $user, $seller): void {
            if ($seller === null) {
                $seller = Seller::query()->create([
                    ...$request->validated(),
                    'status' => SellerStatusEnum::PENDING,
                ]);

                $seller->users()->attach($user, ['role' => SellerUserRoleEnum::OWNER->value]);

                $seller->statusHistories()->create([
                    'from_status' => null,
                    'to_status' => SellerStatusEnum::PENDING,
                    'changed_by' => $user->id,
                ]);

                return;
            }

            $seller->update($request->validated());
            $seller->transitionTo(SellerStatusEnum::PENDING, $user);
        });

        return redirect()
            ->route('seller-application.create')
            ->with('status', trans('Your seller application has been received!'));
    }
}
