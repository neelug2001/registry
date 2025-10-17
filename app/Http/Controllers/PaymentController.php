<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use App\Models\Order; 
use App\Models\User; 
use Illuminate\Support\Facades\Validator;
use App\Models\Document;
use App\Models\Domain;
use App\Models\DocumentUpload;
use Illuminate\Support\Facades\Crypt;


class PaymentController extends Controller
{

   
//   public function createRazorpayOrder(Request $request)
// {
//         $validator = Validator::make($request->all(), [
//     'name' => 'required',
//     'phone' => 'required',
//     'email' => 'required|email',
//     'country' => 'required',
//     'state' => 'required',
//     'city' => 'required',
//     'address' => 'required',
//     'amount' => 'required|numeric',
//     'domain' => 'required|string',
//     'duration' => 'required|integer',
// ]);

// if ($validator->fails()) {
//     return response()->json([
//         'error' => 'Validation failed.',
//         'messages' => $validator->errors()
//     ], 422);
// }



//     $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

//     $amountInPaise = (int) $request->amount * 100;

//     try {
//         $order = $api->order->create([
//             'receipt' => uniqid(),
//             'amount' => $amountInPaise,
//             'currency' => 'INR',
//             'payment_capture' => 1,
//         ]);

//          $user = Auth::user();
//         $orderModel = Order::create([
//             'user_id' => $user->id,
//             'razorpay_order_id' => $order->id,
//             'domain_name' => $request->domain,
//             'duration' => $request->duration,
//             'amount' => $request->amount,
//             'currency' => 'INR',
//             'status' => 'pending',
//         ]);

//         // Update user's address and info
//         $user->update([
//             'name' => $request->name,
//             'contact_number' => $request->phone,
//             'country' => $request->country,
//             'state' => $request->state,
//             'city' => $request->city,
//             'address' => $request->address,
//         ]);

//         return response()->json([
//             'id' => $order->id,
//             'amount' => $amountInPaise,
//         ]);
//     } catch (\Exception $e) {
//         Log::error('Razorpay Order Error:', ['message' => $e->getMessage()]);
//         return response()->json(['error' => 'Failed to create Razorpay order.']);
//     }
// }





// public function createRazorpayOrder(Request $request)
// {
//     $validator = Validator::make($request->all(), [
//         'name' => 'required',
//         'phone' => 'required',
//         'email' => 'required|email',
//         'country' => 'required',
//         'state' => 'required',
//         'city' => 'required',
//         'address' => 'required',
//         'amount' => 'required|numeric',
//         'domain' => 'required|string',
//         'duration' => 'required|integer',
//         'discount_id' => 'nullable|exists:discounts,id', 
//         'discount_amount' => 'nullable|numeric', 
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'error' => 'Validation failed.',
//             'messages' => $validator->errors()
//         ], 422);
//     }

//     $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
//     $amountInPaise = (int) $request->amount * 100;

//     try {
//         $order = $api->order->create([
//             'receipt' => uniqid(),
//             'amount' => $amountInPaise,
//             'currency' => 'INR',
//             'payment_capture' => 1,
//         ]);

//         $user = Auth::user();
//          $orderModel = Order::create([
//             'user_id' => $user->id,
//             'razorpay_order_id' => $order->id,
//             'domain_name' => $request->domain,
//             'duration' => $request->duration,
//             'amount' => $request->amount,
//             'currency' => 'INR',
//             'status' => 'pending',
//             'discount_id' => $request->discount_id, 
//             'discount_amount' => $request->discount_amount, 
//         ]);

//         $user->update([
//             'name' => $request->name,
//             'contact_number' => $request->phone,
//             'country' => $request->country,
//             'state' => $request->state,
//             'city' => $request->city,
//             'address' => $request->address,
//         ]);

//         return response()->json([
//             'id' => $order->id,
//             'amount' => $amountInPaise,
//         ]);
//     } catch (\Exception $e) {
//         Log::error('Razorpay Order Error:', ['message' => $e->getMessage()]);
//         return response()->json(['error' => 'Failed to create Razorpay order.']);
//     }
// }




public function createRazorpayOrder(Request $request)
{
     $validator = Validator::make($request->all(), [
        'name' => 'required',
        'phone' => 'required',
        'email' => 'required|email',
        'country' => 'required',
        'state' => 'required',
        'city' => 'required',
        'address' => 'required',
        'amount' => 'required|numeric',
        'domain' => 'required|string',
        'duration' => 'required|integer',
        'discount_id' => 'nullable',  
        'discount_amount' => 'nullable',  
    ]);

    if ($validator->fails()) {
        return response()->json([
            'error' => 'Validation failed.',
            'messages' => $validator->errors()
        ], 422);
    }

    $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
    $amountInPaise = (int) $request->amount * 100; 

    try {
         $order = $api->order->create([
            'receipt' => uniqid(),  
            'amount' => $amountInPaise,
            'currency' => 'INR',
            'payment_capture' => 1,  
        ]);

        Log::info('Razorpay Order Created', [
            'razorpay_order_id' => $order->id,
            'amount' => $amountInPaise,
        ]);

        $user = Auth::user();

        $orderModel = Order::create([
            'user_id' => $user->id,
            'razorpay_order_id' => $order->id,
            'domain_name' => $request->domain,
            'duration' => $request->duration,
            'amount' => $request->amount,
            'currency' => 'INR',
            'status' => 'pending',
            'discount_id' => $request->discount_id,  
            'discount_amount' => $request->discount_amount,  
        ]);

         Log::info('Order created in database', [
            'order_id' => $orderModel->id,
            'user_id' => $user->id,
            'discount_id' => $request->discount_id,
            'discount_amount' => $request->discount_amount,
        ]);

        $user->update([
            'name' => $request->name,
            'contact_number' => $request->phone,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'address' => $request->address,
        ]);

         return response()->json([
            'id' => $order->id,
            'amount' => $amountInPaise,
        ]);
    } catch (\Exception $e) {
        Log::error('Razorpay Order Error:', ['message' => $e->getMessage()]);
        return response()->json(['error' => 'Failed to create Razorpay order.']);
    }
}


// public function completePayment(Request $request)
// {
//     $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

//     try {
//         $api->utility->verifyPaymentSignature([
//             'razorpay_order_id' => $request->razorpay_order_id,
//             'razorpay_payment_id' => $request->razorpay_payment_id,
//             'razorpay_signature' => $request->razorpay_signature,
//         ]);

//         $order = Order::where('razorpay_order_id', $request->razorpay_order_id)->firstOrFail();
//         $order->update([
//             'razorpay_payment_id' => $request->razorpay_payment_id,
//             'razorpay_signature' => $request->razorpay_signature,
//             'status' => 'completed',
//         ]);


//     //  Create a domain entry

//         $user = Auth::user();
//         $domainParts = explode('.', $order->domain_name); 

//         Domain::create([
//             'domain_name' => $domainParts[0], 
//             'extension' => '.' . $domainParts[1], 
//             'price' => $order->amount,
//             'currency' => $order->currency,
//             'domain_status' => 'payment_paid', 
//             'seller_id' => $user->id,
//             'description' => 'Domain registered via order ID: ' . $order->id,
//             'listed_at' => now(),
//         ]); 


//         return redirect()->route('checkout')->with('success', 'Payment successful and order placed!');
//     } catch (\Exception $e) {

//         Log::error('Payment verification failed', ['error' => $e->getMessage()]);
//         return redirect()->route('thankyoupage')->with('error', 'Payment verification failed!');
//     }
// }



// public function thankyoupage()
// {

//      $documents = Document::where('status', 1)->get();

//     return view('domain.thankyoupage', compact('documents'));
  
// }




public function completePayment(Request $request)
{
    $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

    try {
        $api->utility->verifyPaymentSignature([
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature,
        ]);

        $order = Order::where('razorpay_order_id', $request->razorpay_order_id)->firstOrFail();
        $order->update([
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature,
            'status' => 'completed',
        ]);

        $user = Auth::user();
        $domainParts = explode('.', $order->domain_name); // example: example.com

        if (count($domainParts) < 2) {
            Log::warning('Invalid domain format: ' . $order->domain_name);
            return redirect()->route('thankyoupage')->with('error', 'Invalid domain format.');
        }

        $expiryDate = now()->addYears($order->duration);

        $domain = Domain::create([
            'domain_name' => $domainParts[0],
            'extension' => '.' . $domainParts[1],
            'price' => $order->amount,
            'currency' => $order->currency,
            'domain_status' => '2',
            'seller_id' => $user->id,
            'description' => 'Domain registered via order ID: ' . $order->id,
            'listed_at' => now(),
            'expiry_date' => $expiryDate,
        ]);
        

        Log::info('Domain successfully created:', $domain->toArray());

        // return redirect()->route('thankyoupage')->with('success', 'Payment successful and order placed!');
  
        return redirect()->route('thankyoupage', [
        'domain_id' => encrypt($domain->id)
    ])->with('success', 'Payment successful and order placed!');

    } catch (\Exception $e) {
        Log::error('Payment verification failed', ['error' => $e->getMessage()]);
        return redirect()->route('thankyoupage')->with('error', 'Payment verification failed!');
    }
}








// public function thankyoupage(Request $request)
// {
//     try {
//         $encrypted = $request->query('domain_id');

//         if (!$encrypted) {
//             return redirect()->route('index')->with('error', 'Missing domain reference.');
//         }

//         $domainId = Crypt::decrypt($encrypted); 

//         $domain = Domain::where('id', $domainId)
//                         ->where('seller_id', Auth::id())
//                         ->firstOrFail();

//         $documents = Document::where('status', 1)->get();

//         $uploadedDocumentIds = DocumentUpload::where('user_id', Auth::id())
//                                              ->where('domain_id', $domainId)
//                                              ->pluck('document_id')
//                                              ->toArray();

//         $pendingDocuments = $documents->filter(function ($doc) use ($uploadedDocumentIds) {
//             return !in_array($doc->id, $uploadedDocumentIds);
//         });

//         return view('domain.thankyoupage', [
//             'documents'    => $pendingDocuments,
//             'allUploaded'  => $pendingDocuments->isEmpty(),
//             'domainId'     => $encrypted 
//         ]);

//     } catch (\Exception $e) {
//         \Log::error('Domain decryption failed or domain not found: ' . $e->getMessage());
//         return redirect()->route('index')->with('error', 'Invalid or expired link.');
//     }
// }






    public function thankyoupage(Request $request)
    {
        try {
            $encrypted = $request->query('domain_id');

            if (!$encrypted) {
                return redirect()->route('index')->with('error', 'Missing domain reference.');
            }

            $domainId = Crypt::decrypt($encrypted); 

            if (!Auth::check()) {
                return redirect()->route('user.login')->with('error', 'Unauthorized access.');
            }

            $domain = Domain::where('id', $domainId)
                            ->where('seller_id', Auth::id())
                            ->firstOrFail();

            $documents = Document::where('status', 1)->get();

            $uploadedDocumentIds = DocumentUpload::where('user_id', Auth::id())
                                                ->where('domain_id', $domainId)
                                                ->pluck('document_id')
                                                ->toArray();

            $pendingDocuments = $documents->filter(function ($doc) use ($uploadedDocumentIds) {
                return !in_array($doc->id, $uploadedDocumentIds);
            });

            // $previousUploads = DocumentUpload::where('user_id', Auth::id())
            //                                 ->whereNotIn('domain_id', [$domainId])
            //                                 ->whereIn('document_id', $documents->pluck('id'))
            //                                 ->get()
            //                                 ->groupBy('document_id');

            $previousUploads = DocumentUpload::where('user_id', Auth::id())
            ->whereNotIn('domain_id', [$domainId])
            ->whereIn('document_id', $documents->pluck('id'))
            ->latest()
            ->get(); 

            return view('domain.thankyoupage', [
                'documents'         => $pendingDocuments,
                'allUploaded'       => $pendingDocuments->isEmpty(),
                'domainId'          => $encrypted,
                'previousUploads'   => $previousUploads,
            ]);

        } catch (\Exception $e) {
            \Log::error('Domain decryption failed or domain not found: ' . $e->getMessage());
            return redirect()->route('index')->with('error', 'Invalid or expired link.');
        }
    }






//for frontend
  public function createOrder(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $order = $api->order->create([
            'receipt' => 'order_rcptid_' . uniqid(),
            'amount' => $request->amount,
            'currency' => 'INR'
        ]);

        return response()->json([
            'order_id' => $order['id']
        ]);
    }

    
    public function verifyPayment(Request $request)
    {
        try {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error("Razorpay Error: " . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
