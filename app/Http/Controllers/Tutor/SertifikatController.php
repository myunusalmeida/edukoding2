<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKelas;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    public function index()
    {
        $pendaftaran = PendaftaranKelas::whereHas('penugasan', fn ($query) => $query->where('tutor_id', Auth::id()))
            ->with(['siswa', 'kelas', 'sertifikat'])
            ->get();

        $title = 'Upload Sertifikat';

        return view('pages.tutor.sertifikat.index', compact('pendaftaran', 'title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran_kelas,id',
            'sertifikat' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ], [
            'sertifikat.required' => 'Silakan unggah sertifikat',
            'sertifikat.mimes' => 'Sertifikat harus berupa PDF / JPG / JPEG / PNG',
            'sertifikat.max' => 'Ukuran sertifikat maksimal 5MB'
        ]);

        $pendaftaran = PendaftaranKelas::where('id', $request->pendaftaran_id)
            ->whereHas('penugasan', fn ($query) => $query->where('tutor_id', Auth::id()))
            ->with('sertifikat')
            ->firstOrFail();

        // Hapus file lama bila ada
        if ($pendaftaran->sertifikat) {
            Storage::disk('public')->delete($pendaftaran->sertifikat->file_path);
        }

        $path = $request->file('sertifikat')->store('sertifikat', 'public');

        Sertifikat::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'tutor_id' => Auth::id(),
                'siswa_id' => $pendaftaran->siswa_id,
                'file_path' => $path,
            ]
        );

        return redirect()->route('tutor.sertifikat.index')->with('success', 'Sertifikat berhasil disimpan untuk siswa tersebut.');
    }
}
