<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DietPlanController extends Controller
{
    /**
     * Display the public diet plans collection page.
     */
    public function index()
    {
        return view('diet-plans');
    }
}
