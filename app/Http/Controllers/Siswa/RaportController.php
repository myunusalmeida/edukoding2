<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Raport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RaportController extends Controller
{
    public function index()
    {
        $siswaId = Auth::user()->id;

        $raport = Raport::whereHas('pendaftaran', function ($q) use ($siswaId) {
            $q->where('siswa_id', $siswaId);
        })
            ->with(['pendaftaran.kelas'])
            ->get();
        $title = 'Raport';
        return view('pages.siswa.raport.index', compact('raport', 'title'));
    }

    public function show($id)
    {
        $siswaId = Auth::user()->id;

        $raport = Raport::where('id', $id)
            ->whereHas('pendaftaran', function ($q) use ($siswaId) {
                $q->where('siswa_id', $siswaId);
            })
            ->with('pendaftaran.kelas', 'pendaftaran.siswa')
            ->firstOrFail();

        $title = 'Detail raport';
        return view('pages.siswa.raport.show', compact('raport', 'title'));
    }
}
