<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\KetersediaanTutor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TutorAvailabilityController extends Controller
{
    public function index()
    {
        $tutor = Auth::user();

        $ketersediaan = KetersediaanTutor::where('tutor_id', $tutor->id)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        $namaHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $title = 'Ketersediaan Tutor';
        return view('pages.tutor.ketersediaan.index', compact('ketersediaan', 'namaHari', 'title'));
    }

    public function form()
    {
        $tutor = Auth::user();

        $slots = [];
        $start = Carbon::createFromTime(7, 0);
        $end = Carbon::createFromTime(20, 0);

        while ($start < $end) {
            $slotEnd = $start->copy()->addHour();
            $slots[] = [
                'start' => $start->format('H:i'),
                'end' => $slotEnd->format('H:i'),
            ];
            $start->addHour();
        }

        $selected = KetersediaanTutor::where('tutor_id', $tutor->id)->get();
        $title = 'Ketersediaan Tutor';
        return view('pages.tutor.ketersediaan.create', compact('slots', 'selected', 'title'));
    }

    public function store(Request $request)
    {
        $tutor = Auth::user();

        $request->validate([
            'hari' => 'required|integer|between:0,6',
            'slot' => 'required|array',
            'slot.*' => 'string'
        ], [
            'hari.required' => 'Hari wajib diisi',
            'slot' => 'Slot wajib diisi',
        ]);

        KetersediaanTutor::where('tutor_id', $tutor->id)
            ->where('hari', $request->hari)
            ->delete();

        foreach ($request->slot as $time) {
            $explode = explode('-', $time);
            $start = trim($explode[0]);
            $end = trim($explode[1]);

            KetersediaanTutor::create([
                'tutor_id' => $tutor->id,
                'hari' => $request->hari,
                'jam_mulai' => $start,
                'jam_selesai' => $end
            ]);
        }

        return redirect()->route('tutor.ketersediaan.index')->with('success', 'Ketersediaan berhasil disimpan.');
    }
}
