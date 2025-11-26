<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKelas;
use App\Models\Raport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RaportController extends Controller
{
    public function index()
    {
        $raport = Raport::with(['pendaftaran.siswa', 'pendaftaran.kelas'])
            ->latest()
            ->get();

        $title = 'Raport';
        return view('pages.tutor.raport.index', compact('raport', 'title'));
    }

    public function create()
    {
        $pendaftaran = PendaftaranKelas::whereHas('penugasan', function ($query) {
            $query->where('tutor_id', Auth::id());
        })
            ->with(['siswa', 'kelas', 'penugasan'])
            ->get();
        $title = 'Buat raport';
        return view('pages.tutor.raport.create', compact('pendaftaran', 'title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required',
            'nilai' => 'required|min:0|max:100'
        ], [
            'pendaftaran_id.required' => 'Kelas dan siswa harus jelas',
            'nilai.required' => 'Nilai harus diisi',
            'nilai.min' => 'Minimal nilai 0',
            'nilai.max' => 'Maksimal nilai 100'
        ]);

        Raport::create($request->all());
        return redirect()->route('raport.index')->with('success', 'Raport berhasil dibuat');
    }

    public function show(Raport $raport)
    {
        $raport->load(['pendaftaran.siswa', 'pendaftaran.kelas', 'pendaftaran.tutor']);
        $title = 'Detail raport';
        return view('pages.tutor.raport.show', compact('raport', 'title'));
    }

    public function destroy(Raport $raport)
    {
        $raport->delete();
        return redirect()->route('raport.index')->with('success', 'Raport berhasil dihapus');
    }
}
