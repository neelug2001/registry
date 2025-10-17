<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Domain;

class HomeController extends Controller
{

//   public function index()
// {
//     $orders = auth()->user()->orders;

//     $domainDetails = $orders->map(function ($order) {
//          $expiryDate = \Carbon\Carbon::parse($order->created_at)->addYears($order->duration);

//         $status = $expiryDate->isFuture() ? 'Active' : 'Expired';

//         return [
//             'domain_name' => $order->domain_name,
//             'duration' => $order->duration, 
//             'purchase_year' => \Carbon\Carbon::parse($order->created_at)->year, 
//             'status' => ucfirst($status), 
//             'expiry_date' => $expiryDate->format('d-m-Y'), 
//             'amount' => $order->amount, 
//             'created_at' => \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i:s'), 
//         ];
        
//     });

//       $activeDomainsCount = $domainDetails->filter(function ($domain) {
//         return $domain['status'] === 'Active';
//     })->count();

//     return view('dashboard', compact('domainDetails','activeDomainsCount'));
// }



public function index() 
{
    $orders = auth()->user()->orders;

    $domainDetails = $orders->map(function ($order) {
        $expiryDate = \Carbon\Carbon::parse($order->created_at)->addYears($order->duration);

        $status = $expiryDate->isFuture() ? 'Active' : 'Expired';

        return [
            'domain_name' => $order->domain_name,
            'duration' => $order->duration, 
            'purchase_year' => \Carbon\Carbon::parse($order->created_at)->year, 
            'status' => ucfirst($status), 
            'expiry_date' => $expiryDate->format('d-m-Y'), 
            'amount' => $order->amount, 
            'created_at' => \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i:s'), 
            'expiry_date_object' => $expiryDate 
        ];
    });

    $activeDomainsCount = $domainDetails->filter(function ($domain) {
        return $domain['status'] === 'Active';
    })->count();

    $expiringSoonCount = $domainDetails->filter(function ($domain) {
        return \Carbon\Carbon::now()->diffInDays($domain['expiry_date_object']) <= 30 
               && $domain['status'] === 'Active';
    })->count();

    return view('dashboard', compact('domainDetails', 'activeDomainsCount', 'expiringSoonCount'));
}





// public function showDomainDetails()
// {
    // $orders = auth()->user()->orders;

    // $domainDetails = $orders->map(function ($order) {
    //     $expiryDate = \Carbon\Carbon::parse($order->created_at)->addYears($order->duration);

    //     $status = $expiryDate->isFuture() ? 'Active' : 'Expired';

    //     return [
    //         'domain_name' => $order->domain_name,
    //         'status' => ucfirst($status),  
    //         'expiry_date' => $expiryDate->format('d-m-Y'), 
    //         'duration' => $order->duration, 
    //         'amount' => $order->amount, 
    //         'created_at' => \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i:s'), 
    //         'updated_at' => \Carbon\Carbon::parse($order->updated_at)->format('d-m-Y H:i:s'), 
    //     ];
    // });

   
//     return view('user.domain-details', compact('domainDetails'));
// }

public function showDomainDetails()
{
    $userId = auth()->id();

    $domainStatusMap = [
        1 => 'Pending',
        2 => 'Active',
        3 => 'Suspended',
        4 => 'Expired',
        5 => 'Transferring',
        6 => 'Hold',
        7 => 'Pending Restorable',
        8 => 'Cooling Period',
    ];

    $documentStatusMap = [
        0 => '-',
        1 => '-',
        2 => '-',
        3 => 'Clarification Required',
        4 => 'Rejected',
    ];

    $domains = Domain::where('seller_id', $userId)
        ->where('deleted_at', '!=', 1) 
        ->get();
        

    $domainDetails = $domains->map(function ($domain) use ($domainStatusMap, $documentStatusMap) {
        return [
            'domain_name' => $domain->domain_name,
            'extension' => $domain->extension,
            'price' => $domain->price,
            'currency' => $domain->currency,
            'status' => $domainStatusMap[$domain->domain_status] ?? 'Unknown',
            'document_status' => $documentStatusMap[$domain->document_status] ?? 'N/A',
            'expiry_date' => $domain->expiry_date ? Carbon::parse($domain->expiry_date)->format('d-m-Y') : 'N/A',
            'created_at' => optional($domain->created_at)->format('d-m-Y H:i:s'),
            'updated_at' => optional($domain->updated_at)->format('d-m-Y H:i:s'),
        ];
    });

    return view('user.domain-details', compact('domainDetails'));
}



}
