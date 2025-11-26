<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Support\Facades\Auth;

class SertifikatController extends Controller
{
    public function index()
    {
        $sertifikat = Sertifikat::where('siswa_id', Auth::id())
            ->with(['pendaftaran.kelas', 'pendaftaran.penugasan.tutor'])
            ->orderBy('created_at', 'desc')
            ->get();

        $title = 'Sertifikat Saya';
        return view('pages.siswa.sertifikat.index', compact('sertifikat', 'title'));
    }
}
