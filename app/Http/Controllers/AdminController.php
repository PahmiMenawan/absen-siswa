<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $data = Presensi::with('user')
            ->latest()
            ->get();

        return view('admin.presensi', compact('data'));
    }
}
