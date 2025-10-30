<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //This method is used to show dashboard for user
    public function index(){
        return view('dashboard');
    }
}
