<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\SesiMengajar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $tutorId = Auth::user()->id;

        $today = Carbon::today();
        $startWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);
        $startMonth = Carbon::now()->startOfMonth();
        $endMonth = Carbon::now()->endOfMonth();

        $sesiHariIni = SesiMengajar::whereHas('penugasan', function ($q) use ($tutorId) {
            $q->where('tutor_id', $tutorId);
        })
            ->whereDate('tanggal_sesi', $today)
            ->orderBy('jam_mulai')
            ->get();

        $sesiMingguIni = SesiMengajar::whereHas('penugasan', function ($q) use ($tutorId) {
            $q->where('tutor_id', $tutorId);
        })
            ->whereBetween('tanggal_sesi', [$startWeek, $endWeek])
            ->orderBy('tanggal_sesi')
            ->orderBy('jam_mulai')
            ->get();

        // Statistik
        $totalSesiHariIni = $sesiHariIni->count();
        $totalSesiMingguIni = $sesiMingguIni->count();

        $totalSesiBulanIni = SesiMengajar::whereHas('penugasan', function ($q) use ($tutorId) {
            $q->where('tutor_id', $tutorId);
        })
            ->whereBetween('tanggal_sesi', [$startMonth, $endMonth])
            ->count();

        $totalMurid = Auth::user()->penugasan->count();

        $title = 'Dashboard';
        return view('pages.tutor.dashboard', compact(
            'sesiHariIni',
            'sesiMingguIni',
            'totalSesiHariIni',
            'totalSesiMingguIni',
            'totalSesiBulanIni',
            'totalMurid',
            'title'
        ));
    }
}
