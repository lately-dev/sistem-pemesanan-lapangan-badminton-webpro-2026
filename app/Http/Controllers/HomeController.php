<?php

namespace App\Http\Controllers;

use App\Models\Court;

class HomeController extends Controller
{
    public function index()
    {
        $courts = Court::orderBy('id')->get();

        return view('home', compact('courts'));
    }
}
