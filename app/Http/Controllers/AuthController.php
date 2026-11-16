<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function getLogin()
    {
        return view('auth.login');
    }

    public function postLogin(LoginRequest $request){
        $credentials = $request->validated();
        if (Auth::attempt(['username' => $credentials['username'] , 'password'=>$credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }
    }
    public function getLogout(){
        Auth::logout();
        return redirect()->intended('/login');
    }
    public function getRegister(){
        return view('auth.register');
    }
    public function postRegister(RegisterRequest $request){
        $inputs = $request->validated();
        $user = User::query()->create($inputs);
        Auth::login($user);
        return redirect()->intended('/');

    }
}
