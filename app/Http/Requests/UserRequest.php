<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Ambil ID tutor atau siswa (keduanya pakai table users)
        $id = $this->tutor->id ?? $this->siswa->id ?? null;

        return [
            'name' => 'required',
            'username' => 'required|alpha_dash|unique:users,username,' . $id,
            'password' => 'nullable|min:6',
            'phone' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required',
            'status' => 'required|in:pending,aktif,tidak_aktif'
        ];
    }


    public function messages(): array
    {
        return [
            'name.required' => 'Nama tutor wajib diisi.',

            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh mengandung huruf, angka, garis bawah, atau strip.',
            'username.unique' => 'Username sudah digunakan, silakan pilih yang lain.',

            'password.min' => 'Password minimal harus terdiri dari 6 karakter.',

            'phone.required' => 'Nomor telepon wajib diisi.',

            'alamat.required' => 'Alamat wajib diisi.',

            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',

            'status.required' => 'Status wajib diisi.',
            'status.in' => 'Status harus salah satu dari: pending, aktif, atau tidak aktif.',
        ];
    }
}
