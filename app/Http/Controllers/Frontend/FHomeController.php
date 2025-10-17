<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FHomeController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        $domainextentions = [];
        return view('frontend.index', compact('domainextentions'));
    }
}
