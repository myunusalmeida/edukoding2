<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $student = Auth::user();
        $title = 'Profil Saya';

        return view('pages.siswa.profile', compact('student', 'title'));
    }

    public function update(Request $request)
    {
        $student = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'max:255',
                Rule::unique('users')->ignore($student->id),
            ],
            'phone' => 'required|string|max:32',
            'alamat' => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date',
        ]);

        $student->update($data);

        return redirect()->route('siswa.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
