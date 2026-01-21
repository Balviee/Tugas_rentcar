<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('mobil')->get();

        return view('transaksi.index', compact('transaksis'));
    }
}
