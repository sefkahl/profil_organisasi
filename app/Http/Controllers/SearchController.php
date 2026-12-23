<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request) 
    {
      $keyword = $request->keyword;
      return view('frontend.search', compact('keyword'));
    }
}