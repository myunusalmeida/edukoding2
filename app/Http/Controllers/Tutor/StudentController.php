<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {
        $penugasan = Auth::user()->penugasan()
            ->with([
                'pendaftaran.siswa',
                'pendaftaran.kelas',
                'sesi' => function ($query) {
                    $query->orderBy('tanggal_sesi')->orderBy('jam_mulai');
                },
            ])
            ->get()
            ->filter(fn ($item) => $item->pendaftaran !== null);

        $students = $penugasan->map(function ($assignment) {
            $pendaftaran = $assignment->pendaftaran;
            $siswa = $pendaftaran->siswa;

            $nextSession = $assignment->sesi->where('status', 'akan_datang')->first();
            $lastSession = $assignment->sesi->where('status', 'selesai')->sortByDesc('tanggal_sesi')->first();

            return [
                'penugasan_id' => $assignment->id,
                'pendaftaran_id' => $pendaftaran->id,
                'name' => $siswa->name,
                'email' => $siswa->email,
                'phone' => $siswa->phone,
                'alamat' => $siswa->alamat,
                'tanggal_lahir' => $siswa->tanggal_lahir,
                'kelas' => $pendaftaran->kelas->nama_kelas ?? '-',
                'mode' => $pendaftaran->mode,
                'status' => $pendaftaran->status,
                'next_session' => $nextSession,
                'last_session' => $lastSession,
                'sesi_count' => $assignment->sesi->count(),
            ];
        })->values();

        $title = 'Murid Saya';
        return view('pages.tutor.siswa.index', compact('students', 'title'));
    }
}
