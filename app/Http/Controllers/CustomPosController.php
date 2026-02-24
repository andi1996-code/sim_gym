<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomPosController extends Controller
{
    public function index()
    {
        return view('pos.index');
    }

    public function attendance()
    {
        return view('pos.attendance');
    }
}
