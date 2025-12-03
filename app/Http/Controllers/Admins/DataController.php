<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller; // ini HARUS ada!

class dataController extends Controller
{
    public function index()
    {
        return view('admins.data');
    }
}
