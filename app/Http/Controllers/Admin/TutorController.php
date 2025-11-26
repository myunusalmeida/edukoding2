<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TutorController extends Controller
{
    public function index()
    {
        $tutor = User::where('role', 'tutor')->latest()->get();
        $title = 'Tutor';
        return view('pages.admin.tutor.index', compact('tutor', 'title'));
    }

    public function create()
    {
        $title = 'Tambah Tutor';
        return view('pages.admin.tutor.create', compact('title'));
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['role'] = 'tutor';
        User::create($data);
        return redirect()->route('tutor.index')->with('success', 'Tutor berhasil ditambahkan');
    }

    public function show(User $tutor)
    {
        $title = 'Detail ' . $tutor->name;
        return view('pages.admin.tutor.show', compact('tutor', 'title'));
    }

    public function edit(User $tutor)
    {
        $title = 'Edit Tutor ' . $tutor->name;
        return view('pages.admin.tutor.edit', compact('tutor', 'title'));
    }

    public function update(UserRequest $request, User $tutor)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $tutor->update($data);

        return redirect()->route('tutor.index')->with('success', 'Tutor berhasil diperbarui');
    }

    public function destroy(User $tutor)
    {
        $tutor->delete();
        return redirect()->back()->with('success', 'Tutor berhasil dihapus');
    }
}
