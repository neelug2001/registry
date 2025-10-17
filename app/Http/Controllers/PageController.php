<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Offer;
use App\Models\TipOfTheDay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
  
// Controller: AdminOfferController.php

public function create()
{
    return view('admin.add_offer');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'discount' => 'required|numeric|min:0|max:100',
         'discount_type' => 'required|in:flat,percentage', 
        'exp_date' => 'required|date',
        'status' => 'required|boolean',
    ]);

    Offer::create($validated);

    return redirect()->route('admin.add-offer')->with('success', 'Offer added successfully!');
}

public function index()
{
    $offers = Offer::all();  
    return view('admin.add_offer', compact('offers'));
}

public function edit($id)
{
    $offer = Offer::findOrFail($id);
    return view('admin.edit_offer', compact('offer'));
}


public function update(Request $request, $id)
{
     $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'discount' => 'required|numeric|min:0|max:100',
          'discount_type' => 'required|in:flat,percentage', 
        'exp_date' => 'required|date',
        'status' => 'required|boolean',
    ]);

     $offer = Offer::findOrFail($id);
    $offer->update($validated);

    return redirect()->route('admin.add-offer')->with('success', 'Offer updated successfully!');
}


public function destroy($id)
{
    Offer::destroy($id);
    return redirect()->route('admin.add-offer')->with('success', 'Offer deleted successfully!');
}

}