<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        Log::info('Redirecting to Google for authentication.');

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            Log::info('Received callback from Google.');

            $googleUser = Socialite::driver('google')->stateless()->user();
            Log::info('Google user details received.', [
                'id' => $googleUser->getId(),
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar(),
            ]);

            // Try to find user
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                Log::info('Existing user found.', ['user_id' => $user->id]);
            } else {
                Log::info('No existing user found. Creating new user.');

                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                     'password' => Hash::make('User@123'),
                ]);

                Log::info('New user created.', ['user_id' => $user->id]);
            }

            Auth::login($user);

            Log::info('User logged in successfully.', ['user_id' => $user->id]);

            return redirect()->intended('index');

        } catch (\Exception $e) {
            Log::error('Google login failed.', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect('/login')->withErrors('Login failed. Try again.');
        }
    }
}

