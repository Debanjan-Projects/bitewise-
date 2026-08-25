<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Display the public recipes collection page.
     */
    public function index()
    {
        return view('recipes');
    }
}
