<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $inputs = $request->validated();

        // Mevcut şifre sadece doğrulama için gelir, kayda yazılmaz
        unset($inputs['current_password']);

        Auth::user()->update($inputs);

        return redirect()
            ->route('profile.edit')
            ->with('status', trans('Your personal information has been updated!'));
    }
}
