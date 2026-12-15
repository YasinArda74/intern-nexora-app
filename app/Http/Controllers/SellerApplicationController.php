<?php

namespace App\Http\Controllers;

use App\Enums\SellerStatusEnum;
use App\Enums\SellerUserRoleEnum;
use App\Http\Requests\SellerApplicationRequest;
use App\Models\Seller;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SellerApplicationController extends Controller implements HasMiddleware
{
    /**
     * Staff members work in someone else's store, so they cannot see or send the application form.
     *
     * @return list<Closure>
     */
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next): Response {
                $user = $request->user();

                if ($user->ownedSeller() === null && $user->staffSeller() !== null) {
                    return redirect()
                        ->route('profile')
                        ->with('warning', trans('Staff members cannot apply to open a store.'));
                }

                return $next($request);
            },
        ];
    }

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
