<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Index function
     */
    public function index()
    {
        return view('backend.home.index');
    }
}
