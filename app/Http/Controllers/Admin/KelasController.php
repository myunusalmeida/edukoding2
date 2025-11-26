<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KelasRequest;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::latest()->withCount('pendaftaran')->get();
        $title = 'Kelas';
        return view('pages.admin.kelas.index', compact('kelas', 'title'));
    }

    public function create()
    {
        $title = 'Tambah Kelas';
        return view('pages.admin.kelas.create', compact('title'));
    }

    public function store(KelasRequest $request)
    {
        $data = $request->validated();
        $data['tersedia_online'] = $request->has('tersedia_online');
        $data['tersedia_offline'] = $request->has('tersedia_offline');
        Kelas::create($data);
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan');
    }

    public function show(Kelas $kelas)
    {
        $title = 'Kelas ' . $kelas->nama_kelas;
        return view('pages.admin.kelas.show', compact('kelas', 'title'));
    }

    public function edit(Kelas $kelas)
    {
        $title = 'Edit Kelas ' . $kelas->nama_kelas;
        return view('pages.admin.kelas.edit', compact('kelas', 'title'));
    }

    public function update(KelasRequest $request, Kelas $kelas)
    {
        $data = $request->validated();
        $data['tersedia_online'] = $request->has('tersedia_online');
        $data['tersedia_offline'] = $request->has('tersedia_offline');
        $kelas->update($data);
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diperbarui');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return redirect()->back()->with('success', 'Kelas berhasil dihapus');
    }
}
