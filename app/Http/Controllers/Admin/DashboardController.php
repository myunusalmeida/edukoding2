<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahTutorAktif = User::where('role', 'tutor')->where('status', 'aktif')->count();
        $jumlahTutorPending = User::where('role', 'tutor')->where('status', 'pending')->count();
        $jumlahSiswa = User::where('role', 'siswa')->count();
        $title = 'Dashboard';
        return view('pages.admin.dashboard', compact('jumlahTutorAktif', 'jumlahTutorPending', 'jumlahSiswa', 'title'));
    }
}
