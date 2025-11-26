<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\PembelajaranPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LearningMaterialController extends Controller
{
    public function index()
    {
        $tutor = Auth::user();
        $assignments = $tutor->penugasan()
            ->with([
                'pendaftaran.kelas',
                'materi',
            ])
            ->orderByDesc('id')
            ->get();

        $title = 'Materi Pembelajaran';
        return view('pages.tutor.materi', compact('assignments', 'title'));
    }

    public function store(Request $request)
    {
        $tutor = Auth::user();

        $data = $request->validate([
            'penugasan_id' => [
                'required',
                Rule::exists('penugasan_mengajar', 'id')->where(function ($query) use ($tutor) {
                    $query->where('tutor_id', $tutor->id);
                }),
            ],
            'title' => 'nullable|string|max:255',
            'file' => 'required|file|mimes:pdf|max:5120',
        ]);

        $file = $request->file('file');
        $path = $file->store("materi_pembelajaran/penugasan-{$data['penugasan_id']}", 'public');

        PembelajaranPdf::create([
            'penugasan_id' => $data['penugasan_id'],
            'title' => $data['title'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
        ]);

        return redirect()->route('tutor.materi.index')->with('success', 'PDF pembelajaran berhasil diunggah.');
    }
}
