<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $transaksi = Transaksi::sum('total');
        $mobil     = Mobil::count();
        $user      = User::count();

        return view('dashboard.index', compact('transaksi', 'mobil', 'user'));
    }
}
