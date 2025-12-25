<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Pest\Concerns\Retrievable;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }
}
