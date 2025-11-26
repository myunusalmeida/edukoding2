<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = User::where('role', 'siswa')->latest()->get();
        // SELECT * FROM users WHERE 'role'='siswa' ORDER BY created_at DESC
        $title = 'Siswa';
        return view('pages.admin.siswa.index', compact('siswa', 'title'));
    }

    public function create()
    {
        $title = 'Tambah Siswa';
        return view('pages.admin.siswa.create', compact('title'));
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['role'] = 'siswa';
        User::create($data);
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show(User $siswa)
    {
        $title = 'Detail ' . $siswa->name;
        return view('pages.admin.siswa.show', compact('siswa', 'title'));
    }

    public function edit(User $siswa)
    {
        $title = 'Edit Siswa ' . $siswa->name;
        return view('pages.admin.siswa.edit', compact('siswa', 'title'));
    }

    public function update(UserRequest $request, User $siswa)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diperbarui');
    }

    public function destroy(User $siswa)
    {
        $siswa->delete();
        return redirect()->back()->with('success', 'Siswa berhasil dihapus');
    }
}
