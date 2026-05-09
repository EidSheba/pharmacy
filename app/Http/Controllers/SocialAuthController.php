<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->stateless()
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return view('auth.google-callback', [
                'payload' => json_encode(['success' => false, 'message' => 'Google sign-in was cancelled.']),
            ]);
        }

        // 1. Already linked to this Google account
        $user = User::where('google_id', $googleUser->id)->first();

        if (! $user) {
            // 2. Email exists → link Google to existing account
            $user = User::where('email', $googleUser->email)->first();

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->id,
                    'avatar'    => $googleUser->avatar ?? $user->avatar,
                ]);
            } else {
                // 3. Brand new user → create account
                $user = User::create([
                    'name'      => $googleUser->name,
                    'email'     => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'avatar'    => $googleUser->avatar,
                    'password'  => Hash::make(Str::random(32)),
                    'role'      => 'customer',
                ]);
            }
        }

        // Generate Sanctum token
        $user->tokens()->where('name', 'google_auth')->delete(); // revoke old
        $token = $user->createToken('google_auth')->plainTextToken;

        $payload = json_encode([
            'success' => true,
            'token'   => $token,
            'user'    => [
                'id'     => $user->id,
                'name'   => $user->name,
                'email'  => $user->email,
                'role'   => $user->role,
                'avatar' => $user->avatar,
            ],
        ]);

        return view('auth.google-callback', compact('payload'));
    }
}
