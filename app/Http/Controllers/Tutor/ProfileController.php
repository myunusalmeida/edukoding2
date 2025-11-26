<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $tutor = Auth::user();
        $title = 'Profil Tutor';

        return view('pages.tutor.profile', compact('tutor', 'title'));
    }

    public function update(Request $request)
    {
        $tutor = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'max:255',
                Rule::unique('users')->ignore($tutor->id),
            ],
            'phone' => 'required|string|max:32',
            'alamat' => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date',
        ]);

        $tutor->update($data);

        return redirect()->route('tutor.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
