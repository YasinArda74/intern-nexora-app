<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddressRequest;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(): View
    {
        $addresses = Auth::user()->addresses()
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        return view('addresses.index', compact('addresses'));
    }

    public function create(): View
    {
        return view('addresses.form', ['address' => new Address]);
    }

    public function store(AddressRequest $request): RedirectResponse
    {
        $inputs = $request->validated();

        DB::transaction(function () use ($inputs): void {
            // İlk adres her zaman varsayılan olur
            if (! Auth::user()->addresses()->exists()) {
                $inputs['is_default'] = true;
            }

            if ($inputs['is_default']) {
                Auth::user()->addresses()->update(['is_default' => false]);
            }

            Auth::user()->addresses()->create($inputs);
        });

        return redirect()
            ->route('addresses.index')
            ->with('status', trans('Address has been created!'));
    }

    public function edit(Address $address): View
    {
        // Başka kullanıcının adresi yokmuş gibi davranılır
        if ($address->user_id !== Auth::id()) {
            abort(404);
        }

        return view('addresses.form', compact('address'));
    }

    public function update(AddressRequest $request, Address $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(404);
        }

        $inputs = $request->validated();

        DB::transaction(function () use ($inputs, $address): void {
            // Varsayılan adres kaldırılamaz, başka bir adres varsayılan yapılınca değişir
            if ($address->is_default) {
                $inputs['is_default'] = true;
            }

            if ($inputs['is_default']) {
                Auth::user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }

            $address->update($inputs);
        });

        return redirect()
            ->route('addresses.index')
            ->with('status', trans('Address has been updated!'));
    }

    public function destroy(Address $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(404);
        }

        DB::transaction(function () use ($address): void {
            $address->delete();

            // Varsayılan adres silinirse en yeni adres varsayılan olur
            if ($address->is_default) {
                Auth::user()->addresses()->latest('id')->first()?->update(['is_default' => true]);
            }
        });

        return redirect()
            ->route('addresses.index')
            ->with('status', trans('Address has been deleted!'));
    }
}
