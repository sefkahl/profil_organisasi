<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function frontend()
    {
        return view('frontend.home');
    }
}
