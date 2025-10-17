<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller\Frontend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FrontendHomeController extends Controller
{

  public function index()
{
    $domainextentions=[];
    return view('frontend.index', compact('domainextentions'));
}

}
