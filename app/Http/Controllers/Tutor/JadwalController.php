<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\SesiMengajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $tutorId = Auth::user()->id;

        $jadwal = SesiMengajar::whereHas('penugasan', function ($q) use ($tutorId) {
            $q->where('tutor_id', $tutorId);
        })
            ->orderBy('tanggal_sesi')
            ->orderBy('jam_mulai')
            ->get();

        $title = "Jadwal Mengajar Saya";

        return view('pages.tutor.jadwal.index', compact('jadwal', 'title'));
    }
}
