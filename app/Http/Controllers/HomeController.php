<?php

namespace App\Http\Controllers;

use App\Models\Kelas;

class HomeController extends Controller
{
    public function index()
    {
        $kelas = Kelas::withCount('pendaftaran')->latest()->take(8)->get();

        return view('pages.home.index', compact('kelas'));
    }

    public function show(Kelas $kelas)
    {
        $kelas->loadCount('pendaftaran');
        return view('pages.home.show', compact('kelas'));
    }
}
