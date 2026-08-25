<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display the public about page.
     */
    public function index()
    {
        return view('about');
    }
}
