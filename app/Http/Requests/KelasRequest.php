<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KelasRequest extends FormRequest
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
        return [
            'nama_kelas' => 'required',
            'deskripsi' => 'nullable',
            'jenjang' => 'nullable',
            'harga_per_sesi' => 'required|integer|min:0',
            'tersedia_online' => 'nullable|boolean',
            'tersedia_offline' => 'nullable|boolean'
        ];
    }

    public function messages()
    {
        return [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',

            'harga_per_sesi.required' => 'Harga per sesi wajib diisi.',
            'harga_per_sesi.integer' => 'Harga per sesi harus berupa angka.',
            'harga_per_sesi.min' => 'Harga per sesi tidak boleh kurang dari 0.',

            'tersedia_online.required' => 'Ketersediaan mode online wajib diisi.',
            'tersedia_online.boolean' => 'Format ketersediaan mode online tidak valid.',

            'tersedia_offline.required' => 'Ketersediaan mode offline wajib diisi.',
            'tersedia_offline.boolean' => 'Format ketersediaan mode offline tidak valid.'
        ];
    }
}
