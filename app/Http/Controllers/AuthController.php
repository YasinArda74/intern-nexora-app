<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use LogicException;

class AuthController extends Controller
{
    public function getLogin(): View
    {
        return view('auth.login');
    }

    public function postLogin(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password'], 'is_active' => true])) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        } else {
            return back()->with('error', trans('Wrong username or password'));
        }
    }

    public function postLogout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function getRegister(): View
    {
        return view('auth.register');
    }

    public function postRegister(RegisterRequest $request)
    {
        $inputs = $request->validated();

        $user = User::query()->create($inputs);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verification.notice');
    }

    public function getVerifyEmail(): View
    {
        return view('auth.verify-email');
    }

    public function getVerifyEmailConfirm(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('profile')->with('status', trans('Your email address has been verified.'));
    }

    public function postVerificationNotification(Request $request): RedirectResponse
    {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', trans('A new verification link has been sent to your email address.'));
    }

    public function getForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function postForgotPassword(ForgotPasswordRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $status = Password::sendResetLink($validated);

        if (! in_array($status, [
            Password::ResetLinkSent,
            Password::InvalidUser,
            Password::ResetThrottled,
        ], true)) {
            throw new LogicException('Unexpected password reset link status.');
        }

        return back()->with(
            'status',
            trans('If this email is registered to an account, a password reset link will be sent. If you have made a request recently, please wait a moment.'),
        );
    }

    public function getResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function postResetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $status = Password::reset(
            $validated,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status === Password::PasswordReset) {
            return redirect()->route('login')->with('status', trans('Your password has been successfully reset. You can log in using your new password.'));
        }

        if (in_array($status, [Password::InvalidToken, Password::InvalidUser], true)) {
            return back()
                ->withErrors(['email' => trans('The password reset link is invalid or has expired.')])
                ->withInput(['email' => $validated['email']]);
        }

        throw new LogicException('Unexpected password reset status.');
    }
}
