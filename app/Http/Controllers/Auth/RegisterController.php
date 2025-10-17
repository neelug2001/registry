<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.signup'); 
    }


        public function normalizeIp($ip)
    {
        if ($ip === '::1') {
            return '127.0.0.1';
        } elseif (strpos($ip, '::ffff:') === 0) {
            return substr($ip, 7);
        }
        return $ip;
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'login.password'   => 'required|min:8',
        ]);

        $ipAddress = $this->normalizeIp($request->ip()); 

        $user = User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->input('login.password')),
            'ip_address' => $ipAddress,
        ]);

        $this->sendVerificationCode($user);

        session(['verification_user_id' => $user->id]);

        return redirect()->route('verification.form');
    }


    

    
    protected function sendVerificationCode(User $user)
    {
        $plainCode = random_int(100000, 999999);

        $user->verification_code = Hash::make($plainCode);
        $user->verification_expires_at = now()->addMinutes(10);
        $user->save();

        Mail::to($user->email)->send(new VerificationCodeMail($plainCode));
    }


    public function showVerifyForm()
    {
        if (!session('verification_user_id')) {
            return redirect()->route('register');
        }
        return view('auth.verify'); 
    }

    // public function verify(Request $request)
    // {
    //     $request->validate(['code' => 'required|digits:6']);

    //     $user = User::find(session('verification_user_id'));

    //     if (!$user) {
    //         return redirect()->route('register')
    //                          ->withErrors('User not found. Please register again.');
    //     }

    //     if (!$user->verification_expires_at || now()->greaterThan($user->verification_expires_at)) {
    //         return back()->withErrors('Verification code has expired. Please resend a new code.');
    //     }

    //     if (!Hash::check($request->code, $user->verification_code)) {
    //         return back()->withErrors('Invalid code. Please try again.');
          
    //     }

    //     $user->email_verified_at = now();
    //     $user->verification_code = null;
    //     $user->verification_expires_at = null;
    //     $user->save();

    //     Auth::login($user);
    //     session()->forget('verification_user_id');


    //     return redirect()->route('index')->with('success','Account verified and logged in.');
    // }



    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = User::find(session('verification_user_id'));

        if (!$user) {
            return redirect()->route('register')
                            ->withErrors('User not found. Please register again.');
        }

        if (!$user->verification_expires_at || now()->greaterThan($user->verification_expires_at)) {
            return back()->withErrors('Verification code has expired. Please resend a new code.');
        }

        if (!Hash::check($request->code, $user->verification_code)) {
            return back()->withErrors('Invalid code. Please try again.');
        }

        $user->email_verified_at = now();
        $user->verification_code = null;
        $user->verification_expires_at = null;
        $user->save();

        Auth::login($user);
        session()->forget('verification_user_id');

        return redirect()->route('2fa.permission');
    }

    public function resend(Request $request)
    {
        $user = User::find(session('verification_user_id'));
        if (!$user) return redirect()->route('register');

        $key = 'resend-'.$user->id;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors('Too many resend attempts. Try again later.');
        }
        
        RateLimiter::hit($key, 60); 
        $this->sendVerificationCode($user);

        return back()->with('status','Verification code resent.');
    }



public function showLoginForm()
{
    return view('auth.login'); 
}


public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'login.password' => 'required|string',
    ]);

    $credentials = [
        'email' => $request->input('email'),
        'password' => $request->input('login.password'),
    ];

    if (Auth::attempt($credentials, $request->has('remember'))) {
        $request->session()->regenerate();

        // Get the authenticated user
        $user = Auth::user();

        if ($user->two_fac_auth == 1) {
            return redirect()->route('2fa.setup')->with('success', 'Please verify with 2FA.');
        } else {
            return redirect()->intended(route('index'))->with('success', 'Logged in successfully.');
        }
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->withInput($request->only('email'));
}


    public function permission_tfa()
    {
        return view("auth.permission_2fac");
    }
    
   
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been logged out.');
    }


    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Attempt to send the reset link to this user’s email
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status == Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        } else {
            return back()->withErrors(['email' => __($status)]);
        }
    }

    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->remember_token = Str::random(60);
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        } else {
            return back()->withErrors(['email' => [__($status)]]);
        }
    }
  

    
}
