<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer; 
use Carbon\Carbon;
use App\Library\EPP;
use Validator;
use Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DomainSearchController extends Controller
{
    
    public function searchForm()
    {
        return view('domain.search'); 
    }

 
// public function searchDomain(Request $request)
// {
//     $request->validate([
//         'domain' => [
//             'required',
//             'string',
//             'max:255',
//             'regex:/^[a-zA-Z0-9\-]+$/',
//         ],
//         'extension' => 'required|string|max:10',
//     ], [
//         'domain.regex' => 'Do not include the domain extension (e.g., .com). Select it from the dropdown.',
//     ]);

//     $domain = $request->domain . $request->extension;

//      $price = $this->getDomainPrice($domain);

//     return view('domain.results', compact('domain', 'price'));
// }





// public function searchDomain(Request $request)
// {
//     $request->validate([
//         'domain' => [
//             'required',
//             'string',
//             'max:255',
//             'regex:/^[a-zA-Z0-9\-]+$/',
//         ],
//         'extension' => 'required|string|max:10',
//     ], [
//         'domain.regex' => 'Do not include the domain extension (e.g., .com). Select it from the dropdown.',
//     ]);

//     // Concatenate the domain name with the selected extension
//     $domain = $request->domain . $request->extension;

//     // Get domain price (use your existing logic)
//     $price = $this->getDomainPrice($domain);

//     // Check for a valid offer
//     $offer = Offer::where('status', 1) // Active
//                   ->where('exp_date', '>', Carbon::now()) // Not expired
//                   ->first();

//     // Pass domain, price, and the offer (if exists) to the view
//     return view('domain.results', compact('domain', 'price', 'offer'));
// }


//without duration
// public function searchDomain(Request $request)
// {
//     $request->validate([
//         'domain' => [
//             'required',
//             'string',
//             'max:255',
//             'regex:/^[a-zA-Z0-9\-]+$/',
//         ],
//         'extension' => 'required|string|max:10',
//     ], [
//         'domain.regex' => 'Do not include the domain extension (e.g., .com). Select it from the dropdown.',
//     ]);

//     $domain = $request->domain . $request->extension;

//     $price = $this->getDomainPrice($domain);

//     $offer = Offer::where('status', 1)
//                   ->where('exp_date', '>', Carbon::now())
//                   ->first();

//     $discountApplied = 0;
//     $discountType = 'none'; 

//      if ($offer) {
//         $discountType = $offer->discount_type;

//         if ($offer->discount_type == 'percentage') {
//              $discountApplied = ($price * $offer->discount / 100);
//             $discountedPrice = $price - $discountApplied;
//         } elseif ($offer->discount_type == 'flat') {
//              $discountApplied = $offer->discount;
//             $discountedPrice = $price - $discountApplied;
//         } else {
//             $discountedPrice = $price;
//         }
//     } else {
       
//         $discountedPrice = $price;
//     }

//     return view('domain.results', compact('domain', 'price', 'offer', 'discountedPrice', 'discountApplied', 'discountType'));
// }


public function checkDomainAvailabilityy($domain)
{
    $isAvailable = DB::table('orders')
                    ->where('domain_name', $domain)  
                    ->where('status', 'completed')  
                    ->exists(); 

    return !$isAvailable; 
}


// public function searchDomain(Request $request)
// {
   
   
//     $request->validate([
//         'domain' => [
//             'required'
//          ],
//         'extension' => 'required',
//     ]);

    
//     if ($request->has('domainLangID')) {
//          $domain = $request->domain ;
//           $domainDuration = $request->input('domainDuration'); 
//          $selectedYear = (int) $request->input('selectedYear', 1);
//         if ($selectedYear === 0) {
//             $selectedYear = 1; 
//         }

//      $price = $domainDuration / $selectedYear;
//      } else {
//          $domain = $request->domain;  
//         $extension = $request->extension; 

//         $domain = $domain . $extension;

//         $price = $this->getDomainPrice($domain);
//         $selectedYear= '1';
//     }

  
//             // $epp = new EPP();
//             // $dname = $domainNames . '.' . $extension->domain_extension;
//             // $res = $epp->checkDomainAvailability($dname);

//             // $dom = new \DOMDocument();
//             // $dom->loadXML($res);

//             // $availability = $dom->getElementsByTagNameNS('urn:ietf:params:xml:ns:domain-1.0', 'cd')->item(0)->getElementsByTagName('name')->item(0)->getAttribute('avail');

//     $duration =$selectedYear;
//     $totalPrice = $price * $selectedYear;

//     $offer = Offer::where('status', '1')
//                 ->where('exp_date', '>', Carbon::now())
//                 ->first();

//     $isAvailable = $this->checkDomainAvailabilityy($domain);   
    
    
    
//     $discountApplied = 0;
//     $discountType = 'none'; 

//     if ($offer) {
//         if ($offer->discount_type == 'percentage') {
//             // percentage discount applies on total price as is (already scaled)
//             $discountApplied = ($totalPrice * $offer->discount / 100);
//             $discountedPrice = $totalPrice - $discountApplied;
//         } elseif ($offer->discount_type == 'flat') {
//             // multiply flat discount by number of years selected
//             $discountApplied = $offer->discount * $selectedYear;
//             $discountedPrice = $totalPrice - $discountApplied;
//         } else {
//             $discountedPrice = $totalPrice;
//         }
//     } else {
//         $discountedPrice = $totalPrice;
//     }
   
//     return view('domain.results', compact('domain', 'price', 'offer', 'discountedPrice', 'discountApplied', 'discountType', 'duration', 'totalPrice','isAvailable'));
// }








public function searchDomain(Request $request)
{
    $request->validate([
        'domain' => ['required'],
        'extension' => 'required',
    ]);

    if ($request->has('domainLangID')) {
        $domain = $request->domain;
        $domainDuration = $request->input('domainDuration');
        $selectedYear = (int) $request->input('selectedYear', 1);
        if ($selectedYear === 0) {
            $selectedYear = 1;
        }

        $price = $domainDuration / $selectedYear;
    } else {
        $domain = $request->domain;
        $extension = $request->extension;

        $domain = $domain . $extension;

        $price = $this->getDomainPrice($domain);
        $selectedYear = 1;
    }

    $duration = $selectedYear;
    $totalPrice = $price * $selectedYear;

    

    $offer = Offer::where('status', '1')
                ->where('exp_date', '>', Carbon::now())
                ->where('num_year', '=', $selectedYear)
                ->first();


    $isAvailable = $this->checkDomainAvailabilityy($domain);

    $discountApplied = 0;
    $discountType = 'none';
    $discountedPrice = $totalPrice;

    if ($offer) {
        $discountType = $offer->discount_type;

        if ($discountType == 'percentage') {
            $discountApplied = ($totalPrice * $offer->discount / 100);
            $discountedPrice = $totalPrice - $discountApplied;
        } elseif ($discountType == 'flat') {
             $discountApplied = $offer->discount;
            $discountedPrice = $totalPrice - $discountApplied;
        }
        
        // Avoid negative price
        if ($discountedPrice < 0) {
            $discountedPrice = 0;
        }
    }


    return view('domain.results', compact(
        'domain', 'price', 'offer', 'discountedPrice',
        'discountApplied', 'discountType', 'duration', 'totalPrice', 'isAvailable'
    ));
}





   
   private function getDomainPrice($domain)
    {
        

        $priceRecord = DB::table('domain_extension_prices')
                        ->where('year', 1) 
                        ->first();

        if (!$priceRecord) {
            return response()->json(['error' => 'Price not found for the selected year'], 404);
        }

        return $priceRecord->price;
    }


    

public function proceedToPayment(Request $request)
{
    $domain = $request->input('domain');
    $duration = (int) $request->input('duration', 1);
    $price = $request->input('price');
    $discountId = $request->input('discount_id');
    $discountAmount = $request->input('discount_amount');

    $totalPrice = $price;

    return view('domain.payment', compact('domain', 'duration', 'price', 'totalPrice', 'discountId', 'discountAmount'));
}


//  public function checkDomainAvailability(Request $request)
//     {
//     $rules = [
//         "domainName" => 'required|min:3',  
//         "extension" => 'required',  
//     ];

//         $validator = Validator::make($request->all(), $rules);

//         if ($validator->fails()) {
//             Session::flash('message', $validator->errors()->first());

//             return back();
//         }

//         $domainNames = trim($request->input('domainName'));
//         $domainName = trim($request->input('domainName'));
//         $extension = trim($request->input('extension'));
//         $ext = trim($request->input('extension'));
//         $offer = Offer::where('status', 1)
//                         ->where('exp_date', '>', Carbon::now())
//                         ->first();
//         $domains = [];
     
//             $extension = DB::table('domain_extensions')->where('id', '=', $ext)->first();
             
//             $prices = DB::table('domain_extension_prices')->orderBy('year', 'asc')->get();
            


//             $domains['domainName'] = $domainName . '.' . $ext;
//             $domains['domainPunycode'] = '';
            
            
//             $domains['domainLangID'] = 2;
//             $domains['domainExtensionID'] = $ext;
//             $domains['domainPrice'] = $prices;
//             $domains['offer'] = $offer;


//             // $epp = new EPP();
//             // $dname = $domainNames . '.' . $extension->domain_extension;
//             // $res = $epp->checkDomainAvailability($dname);

//             // $dom = new \DOMDocument();
//             // $dom->loadXML($res);

//             // $availability = $dom->getElementsByTagNameNS('urn:ietf:params:xml:ns:domain-1.0', 'cd')->item(0)->getElementsByTagName('name')->item(0)->getAttribute('avail');

//             $availability = 1;
//             if (DB::table('users')->where('domainName', '=', $domainNames . '.' . $ext)->count() == 0 && $availability == '1') {
//                 $domains['domainAvailability'] = true;

//             } elseif ($availability == 1) {
//                 $domains['domainAvailability'] = false;
//                 $record = DB::table('users')->where('domainName', '=', $domainNames . '.' . $ext)->first();

//                 if ($record->domainStatus == 0) {

//                     $now = now();
//                     $minut = $now->diffInMinutes($record->created_at);
//                     $hours = 480 - $minut;
//                     $times = Carbon::now()->addMinute($hours);

//                     $formattime = date('h:i a', strtotime($times));
//                     $format = date('d/m/Y', strtotime($times));
//                     $domains['domainMessage'] = "This domain is temporarily reserved upto $formattime on $format.";
//                 }
//             } else {
//                 $domains['domainAvailability'] = false;
//             }
//             $data[] = $domains;
        
//         return view('frontend.apply-domain-result', compact('data','offer'));
//     }







    public function checkDomainAvailability(Request $request)
    {
        $rules = [
            "domainName" => 'required|min:3',
            "extension" => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            Session::flash('message', $validator->errors()->first());
            return back();
        }

        $domainName = trim($request->input('domainName'));
        $extensionId = trim($request->input('extension'));
        
        $offer = Offer::where('status', 1)
                    ->where('exp_date', '>', Carbon::now())
                    ->first();
        
        $extension = DB::table('domain_extensions')->where('id', '=', $extensionId)->first();
        
        $prices = DB::table('domain_extension_prices')->orderBy('year', 'asc')->get();
        
        $fullDomain = $domainName . '.' . $extension->domain_extension;

        $domains = [
            'domainName' => $fullDomain,
            'domainPunycode' => '',
            'domainLangID' => 2,
            'domainExtensionID' => $extensionId,
            'domainPrice' => $prices,
            'offer' => $offer
        ];

        try {
            $epp = new EPP(); 
            $res = $epp->checkDomainAvailability($fullDomain);

            $dom = new \DOMDocument();
            $dom->loadXML($res);

            $availability = $dom->getElementsByTagNameNS('urn:ietf:params:xml:ns:domain-1.0', 'cd')
                                ->item(0)
                                ->getElementsByTagName('name')
                                ->item(0)
                                ->getAttribute('avail');
        } catch (\Exception $e) {
            $availability = null;
            Log::error('EPP domain check failed: ' . $e->getMessage());
        }

        if ($availability === '1') {
            $domains['domainAvailability'] = true;
        } else {
            $domains['domainAvailability'] = false;
            $domains['domainMessage'] = "This domain is not available.";
        }

        $data[] = $domains;

        return view('frontend.apply-domain-result', compact('data', 'offer'));
    }


     public function checkDomainAvailabilityuser(Request $request)
    {
    $rules = [
        "domainName" => 'required|min:3',  
        "extension" => 'required',  
    ];


        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            Session::flash('message', $validator->errors()->first());

            return back();
        }

        $domainNames = trim($request->input('domainName'));
        $domainName = trim($request->input('domainName'));
        $extension = trim($request->input('extension'));
        $ext = trim($request->input('extension'));
        $offer = Offer::where('status', 1)
                        ->where('exp_date', '>', Carbon::now())
                        ->first();
        $domains = [];
     
            $extension = DB::table('domain_extensions')->where('id', '=', $ext)->first();
             
            $prices = DB::table('domain_extension_prices')->orderBy('year', 'asc')->get();
            


            $domains['domainName'] = $domainName . '.' . $ext;
            $domains['domainPunycode'] = '';
            
            
            $domains['domainLangID'] = 2;
            $domains['domainExtensionID'] = $ext;
            $domains['domainPrice'] = $prices;
            $domains['offer'] = $offer;


            // $epp = new EPP();
            // $dname = $domainNames . '.' . $extension->domain_extension;
            // $res = $epp->checkDomainAvailability($dname);

            // $dom = new \DOMDocument();
            // $dom->loadXML($res);

            // $availability = $dom->getElementsByTagNameNS('urn:ietf:params:xml:ns:domain-1.0', 'cd')->item(0)->getElementsByTagName('name')->item(0)->getAttribute('avail');

            $availability = 1;
            if (DB::table('users')->where('domainName', '=', $domainNames . '.' . $ext)->count() == 0 && $availability == '1') {
                $domains['domainAvailability'] = true;

            } elseif ($availability == 1) {
                $domains['domainAvailability'] = false;
                $record = DB::table('users')->where('domainName', '=', $domainNames . '.' . $ext)->first();

                if ($record->domainStatus == 0) {

                    $now = now();
                    $minut = $now->diffInMinutes($record->created_at);
                    $hours = 480 - $minut;
                    $times = Carbon::now()->addMinute($hours);

                    $formattime = date('h:i a', strtotime($times));
                    $format = date('d/m/Y', strtotime($times));
                    $domains['domainMessage'] = "This domain is temporarily reserved upto $formattime on $format.";
                }
            } else {
                $domains['domainAvailability'] = false;
            }
            $data[] = $domains;
        
        return view('domain.availability', compact('data','offer'));
    }

public function applyDomainAgreement(Request $request)
{
     $request->validate([
        'domain' => 'required',
        'domainLangID' => 'required',
        'domainExtensionID' => 'required',
        'domainDuration' => 'required',
        'selectedYear' => 'required|integer|min:1', 
    ]);

     $domain = $request->input('domain');
    $domainLangID = $request->input('domainLangID');
    $domainExtensionID = $request->input('domainExtensionID');
    $domainDuration = $request->input('domainDuration');  
    $selectedYear = $request->input('selectedYear');  

     $offer = Offer::where('status', 1)
                  ->where('exp_date', '>', Carbon::now())
                  ->first();
    
     $price = $domainDuration;  

    $discountAmount = 0;
    $discountedPrice = $price;

    if ($offer) {
        if ($offer->discount_type === 'percentage') {
            $discountAmount = ($price * $offer->discount) / 100;
        } elseif ($offer->discount_type === 'flat') {
            $discountAmount = $offer->discount;
        }

        $discountedPrice = max(0, $price - $discountAmount);
    }

    $totalPrice = $discountedPrice * $selectedYear;

    $totalDiscountAmount = $discountAmount * $selectedYear;

    return view('frontend.payment', [
        'domain' => $domain,
        'duration' => $selectedYear,  
        'price' => $price,  
        'discountAmount' => $totalDiscountAmount,  
        'totalPrice' => $totalPrice,  
        'offer' => $offer ? $offer->details : null,  
        'discountId' => $offer ? $offer->id : null,  
    ]);
}




public function proceedToPaymentfront(Request $request)
{
    $request->validate([
        'domain' => 'required|string',
        'duration' => 'required|integer',
        'price' => 'required|numeric',
        'totalPrice' => 'required|numeric',
        'discountId' => 'nullable|integer',
        'discountApplied' => 'nullable|numeric',
    ]);

    return view('domain.payment-confirmation', $request->all());
}



}
