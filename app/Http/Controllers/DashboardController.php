<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function manager()
    {
        return view('manager.dashboard');
    }

    public function commuter()
    {
        return view('commuter.dashboard');
    }
}
