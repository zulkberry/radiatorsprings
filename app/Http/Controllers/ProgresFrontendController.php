<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class ProgresFrontendController extends Controller
{
    public function index()
    {
        return view('frontend.progres'); // sesuai dengan view yang kamu buat
    }
}
