<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class POSController extends Controller
{
    public function index(): View
    {
        return view('pos.index');
    }
}
