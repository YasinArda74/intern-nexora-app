<?php

namespace App\Http\Controllers;

use App\Enums\SellerStatusEnum;
use App\Enums\SellerUserRoleEnum;
use App\Http\Requests\SellerStaffRequest;
use App\Models\Seller;
use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\Response;

class SellerStaffController extends Controller implements HasMiddleware
{
    /**
     * Only the store owner can manage staff. Staff members and regular users go back to their profile.
     *
     * @return list<Closure>
     */
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next): Response {
                if ($request->user()->ownedSeller() === null) {
                    return redirect()
                        ->route('profile')
                        ->with('warning', trans('Only the store owner can manage staff.'));
                }

                return $next($request);
            },
        ];
    }

    public function index(): View
    {
        $store = $this->currentStore();

        return view('modules.sellers.staff', [
            'store' => $store,
            'staff' => $store->staff()->get(),
        ]);
    }

    public function store(SellerStaffRequest $request): RedirectResponse
    {
        $store = $this->currentStore();
        $user = User::query()->where('email', $request->validated('email'))->first();

        if ($store->users()->whereKey($user->id)->exists()) {
            return redirect()
                ->back()
                ->with('warning', trans('This user is already a member of your store.'));
        }

        $store->users()->attach($user, ['role' => SellerUserRoleEnum::STAFF->value]);

        if ($store->isApproved()) {
            $user->assignRole(Role::findOrCreate('seller'));
        }

        return redirect()
            ->route('my-store.staff.index')
            ->with('status', trans('Staff member has been added!'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $store = $this->currentStore();

        if (! $store->staff()->whereKey($user->id)->exists()) {
            return redirect()
                ->route('my-store.staff.index')
                ->with('warning', trans('This user is not a staff member of your store.'));
        }

        $store->users()->detach($user);

        $hasOtherApprovedStore = $user->sellers()
            ->where('status', SellerStatusEnum::APPROVED->value)
            ->exists();

        if (! $hasOtherApprovedStore && $user->hasRole('seller')) {
            $user->removeRole('seller');
        }

        return redirect()
            ->route('my-store.staff.index')
            ->with('status', trans('Staff member has been removed!'));
    }

    /**
     * The store of the signed-in owner. The middleware guarantees it exists.
     */
    private function currentStore(): Seller
    {
        return Auth::user()->ownedSeller();
    }
}
