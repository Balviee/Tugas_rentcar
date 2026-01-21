<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class Homecontroller extends Controller
{
    //
    public function index()
    {
        $mobils = Mobil::all(); // ambil semua data mobil
        return view('home.index', compact('mobils'));
    }
}
