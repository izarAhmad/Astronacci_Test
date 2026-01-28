<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    // Redirect ke Facebook
    public function redirectFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    // Callback dari Facebook
    public function callbackFacebook()
    {
        try {
            $fbUser = Socialite::driver('facebook')->user();

            $user = User::updateOrCreate(
                ['email' => $fbUser->getEmail()],
                [
                    'name' => $fbUser->getName(),
                    'password' => bcrypt(str()->random(16)),
                    'membership_type' => 'A', // default
                ]
            );

            Auth::login($user);

            return redirect('/dashboard');

        } catch (\Exception $e) {
            return redirect('/login')
                ->with('error', 'Login Facebook gagal: ' . $e->getMessage());
        }
    }
}
