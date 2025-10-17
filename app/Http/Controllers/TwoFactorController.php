<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\EmailVerificationMail;

class TwoFactorController extends Controller
{
   
   public function show2FASetup()
{

    $user = Auth::user();
    $google2fa = app('pragmarx.google2fa');

    if ($user->is_2fa_verified == 1) {
        return view('user.2fa_verified');
    }

    if (!$user->google2fa_secret) {
        $user->google2fa_secret = $google2fa->generateSecretKey();
        $user->save();
    }

    $QR_Image = $user->is_2fa_verified == 1 ? null : $google2fa->getQRCodeInline(
        config('app.name'),
        $user->email,
        $user->google2fa_secret
    );

    return view('user.2fa_setup', [
        'QR_Image' => $QR_Image, 
        'secret' => $user->google2fa_secret,
    ]);
}


       public function verify2FA(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $google2fa = app('pragmarx.google2fa');
        $user = Auth::user();

        $valid = $google2fa->verifyKey($user->google2fa_secret, $request->otp);

        if ($valid) {
            $user->is_2fa_verified = 1;
            $user->save();
            return redirect()->route('index')->with('success', '2FA verified!');
        }

        return back()->with('error', 'Invalid code, please try again.');
    }

        public function verifyEmailForLostPhone(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $verificationCode = rand(100000, 999999);
            $user->verification_code = $verificationCode;
            $user->save();

            Mail::to($user->email)->send(new EmailVerificationMail($verificationCode));

             return redirect()->route('otp.enter'); 
        }

        return redirect()->back()->withErrors(['email' => 'Email not found.']);
    }

      public function showOTPPage()
    {
        return view('user.otp_verify');  
    }

       public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = Auth::user();

        if ($user->verification_code == $request->otp) {
            $user->is_2fa_verified = 0; 
            $user->save();

            return redirect()->route('2fa.setup')->with('success', 'Email successfully verified!');
        }

        return back()->with('error', 'Invalid OTP code. Please try again.');
    }

    public function toggle2FA()
        {
            $user = Auth::user();

            $user->two_fac_auth = !$user->two_fac_auth; 
            $user->save();

             return redirect()->back()->with('success', 'Two-factor authentication has been updated.');
        }

        public function show()
    {
        return view('auth.permission_2fac');
    }

   public function store(Request $request)
{
    $request->validate([
        'two_fac_auth' => 'required|boolean',
    ]);

    $user = Auth::user();
    $user->two_fac_auth = $request->input('two_fac_auth');
    $user->save();

    if ($user->two_fac_auth) {
        return redirect()->route('2fa.setup')->with('success', 'Please set up two-factor authentication.');
    } else {
        return redirect()->route('index')->with('success', 'Logged in successfully.');
    }
}


}
