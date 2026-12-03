<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori' => 'required|exists:categories,id_kategori',
            'nama' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'jam_operasional' => 'nullable|string|max:100',
            'estimasi_harga' => 'nullable|numeric|min:0',
            'jenis_harga' => 'required|in:per_orang,per_kelompok',
            'status' => 'required|in:aktif,nonaktif',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kategori.required' => 'Kategori destinasi wajib dipilih.',
            'nama.required' => 'Nama destinasi wajib diisi.',
            'deskripsi.required' => 'Deskripsi destinasi wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'kota.required' => 'Nama kota/kabupaten wajib diisi.',
            'estimasi_harga.required' => 'Estimasi harga wajib diisi.',
            'photos.*.image' => 'File harus berupa gambar.',
            'photos.*.max' => 'Ukuran gambar maksimal 2MB per file.',
        ];
    }
}