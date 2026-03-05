<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Total surat masuk (semua surat yang diterima)
        $totalSuratMasuk = Surat::count();
        
        // Total arsip sama dengan total surat masuk
        $totalArsip = Surat::count();
        
        // Total user aktif dalam sistem
        $totalUser = User::count();
        
        return view('dashboard', compact(
            'totalSuratMasuk',
            'totalArsip',
            'totalUser'
        ));
    }
}