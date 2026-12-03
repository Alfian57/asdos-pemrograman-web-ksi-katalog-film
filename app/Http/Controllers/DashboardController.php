<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', [
            'user' => Auth::user(),
        ]);
    }

    public function tentangKami()
    {
        return view('tentang-kami');
    }

    public function harga()
    {
        return view('harga');
    }
}
