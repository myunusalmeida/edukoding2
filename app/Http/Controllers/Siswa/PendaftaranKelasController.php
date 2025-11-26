<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\PendaftaranKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranKelasController extends Controller
{
    public function index()
    {
        $pendaftaran = PendaftaranKelas::with(['kelas', 'penugasan'])
            ->where('siswa_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        $title = 'Riwayat Pendaftaran';
        return view('pages.siswa.pendaftaran-index', compact('pendaftaran', 'title'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $title = 'Pendaftaran Kelas';

        return view('pages.siswa.pendaftaran', compact('kelas', 'title'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kelas_id'              => 'required|exists:kelas,id',
            'hari_preferensi'       => 'required|integer|between:0,6',
            'jam_mulai_preferensi'  => 'required|date_format:H:i',
            'mode'                  => 'required|in:online,offline',
            'bukti_pembayaran'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data['siswa_id'] = Auth::user()->id;
        $data['status'] = 'pending';
        $data['total_biaya'] = Kelas::findOrFail($request->kelas_id)->harga_per_sesi * 12;

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        PendaftaranKelas::create($data);
        return redirect()->route('siswa.dashboard')->with('success', 'Pendaftaran kelas berhasil dan masih di review oleh admin. Mohon ditunggu ya');
    }
}
