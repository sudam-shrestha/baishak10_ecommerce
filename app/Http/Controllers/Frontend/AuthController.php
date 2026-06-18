<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Socialite;

class AuthController extends Controller
{

    public function login()
    {
        return view('frontend.login');
    }

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $user = Socialite::driver('google')->user();

        $existing_user = User::where('email', $user->email)->first();
        if (!$existing_user) {
            $existing_user =  new User();
            $existing_user->name = $user->name;
            $existing_user->email = $user->email;
            $existing_user->password = Hash::make(rand(100000, 999999));
            $existing_user->save();
        }

        Auth::login($existing_user);

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
