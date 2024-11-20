<?php

namespace App\Http\Controllers;

use App\Models\BankAccounts;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //

    public function index(){

        return view('back.dashboard.dashboard');
    }
}
