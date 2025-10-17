<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin; 
use App\Models\Order;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\AdminLoginLog;

class AdminController extends Controller
{
    
    public function showLoginForm()
    {
        return view('auth.adminlogin'); 
    }

public function authenticate(Request $request)
{
     $validated = $request->validate([
        'email' => 'required|email',
        'login.password' => 'required|string|min:8',
    ]);

    Auth::guard('web')->logout();

    if (Auth::guard('admin')->attempt([
        'email' => $validated['email'], 
        'password' => $validated['login']['password']
    ], $request->remember)) {
        
        AdminLoginLog::create([
            'email' => $validated['email'],
            'action' => 'login',
            'timestamp' => now()
        ]);

        
         return redirect()->route('admin.dashboard'); 
        
    } else {
        return redirect()->route('admin.login.form')->withErrors([
            'email' => 'These credentials do not match our records.'
        ]);
    }
}



  
   public function logout()
    {
        AdminLoginLog::create([
            'email' => Auth::guard('admin')->user()->email,  
            'action' => 'logout',  
            'timestamp' => now(),  
        ]);

        Auth::guard('admin')->logout();

        return redirect('admin/login');
    }



    public function dashboard()
    {
        return view("admin.dashboard");
    }


    public function showAllDomainsForAdmin()
    {
            $orders = Order::with('user', 'offer')->get(); 

            $domainDetails = $orders->map(function ($order) {
            $expiryDate = \Carbon\Carbon::parse($order->created_at)->addYears($order->duration);

            $status = $expiryDate->isFuture() ? 'Active' : 'Expired';

            return [
                'order_id' => $order->id,
                'user_name' => $order->user->name,  
                'domain_name' => $order->domain_name,
                'status' => ucfirst($status),  
                'expiry_date' => $expiryDate->format('d-m-Y'),  
                'duration' => $order->duration,  
                'amount' => $order->amount,  
                'created_at' => \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i:s'),  // Purchase date
                'updated_at' => \Carbon\Carbon::parse($order->updated_at)->format('d-m-Y H:i:s'),  // Last updated
                'offer_name' => $order->offer->title ?? 'No Offer',  
            ];
        });

        return view('admin.domain-details', compact('domainDetails'));
    }



     public function showLog()
    {
         $logs = AdminLoginLog::orderBy('timestamp', 'desc')->paginate(10);  

        return view('admin.logs', compact('logs'));
    }

}
