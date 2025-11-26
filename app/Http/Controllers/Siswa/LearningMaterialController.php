<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PembelajaranPdf;
use App\Models\PendaftaranKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningMaterialController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        $registrations = PendaftaranKelas::with([
            'kelas',
            'penugasan.materi',
        ])
            ->where('siswa_id', $studentId)
            ->whereHas('penugasan')
            ->get()
            ->filter(fn ($registration) => $registration->penugasan !== null);

        $title = 'Materi Pembelajaran';
        return view('pages.siswa.materi', compact('registrations', 'title'));
    }

    public function show(PembelajaranPdf $material)
    {
        $studentId = Auth::id();

        $material->loadMissing('penugasan.pendaftaran');

        if ($material->penugasan->pendaftaran->siswa_id !== $studentId) {
            abort(403);
        }

        $title = 'Lihat Materi';
        return view('pages.siswa.materi-show', compact('material', 'title'));
    }
}
