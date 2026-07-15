<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // When updating, we might ignore checking "after:now" if the tanggal_waktu hasn't changed
        // but the rule says: 'tanggal_waktu' - required, date, after:now
        // To be safe, we will apply rules for store and update.
        // If updating an event that already has sales, we will validate tanggal_waktu in the controller anyway.
        return [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'tanggal_waktu' => 'required|date|after:now',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            
            'tikets' => 'required|array|min:1',
            'tikets.*.tipe' => 'required|in:reguler,premium',
            'tikets.*.harga' => 'required|numeric|min:0',
            'tikets.*.stok' => 'required|integer|min:0',
            'tikets.*.id' => 'nullable|exists:tikets,id',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul event wajib diisi.',
            'judul.string' => 'Judul event harus berupa teks.',
            'judul.max' => 'Judul event tidak boleh lebih dari 255 karakter.',
            'deskripsi.required' => 'Deskripsi event wajib diisi.',
            'deskripsi.string' => 'Deskripsi event harus berupa teks.',
            'lokasi.required' => 'Lokasi event wajib diisi.',
            'lokasi.string' => 'Lokasi event harus berupa teks.',
            'lokasi.max' => 'Lokasi event tidak boleh lebih dari 255 karakter.',
            'kategori_id.required' => 'Kategori event wajib diisi.',
            'kategori_id.exists' => 'Kategori event tidak valid.',
            'tanggal_waktu.required' => 'Tanggal & Waktu event wajib diisi.',
            'tanggal_waktu.date' => 'Tanggal & Waktu event tidak valid.',
            'tanggal_waktu.after' => 'Tanggal & Waktu event harus setelah waktu sekarang.',
            'gambar.image' => 'Gambar event harus berupa file gambar.',
            'gambar.mimes' => 'Format gambar event harus berupa jpg, jpeg, atau png.',
            'gambar.max' => 'Ukuran gambar event tidak boleh lebih dari 2MB.',
            
            'tikets.required' => 'Tiket wajib diisi minimal 1.',
            'tikets.array' => 'Format tiket tidak valid.',
            'tikets.min' => 'Wajib menambahkan minimal 1 tiket.',
            'tikets.*.tipe.required' => 'Tipe tiket wajib diisi.',
            'tikets.*.tipe.in' => 'Tipe tiket harus berupa reguler atau premium.',
            'tikets.*.harga.required' => 'Harga tiket wajib diisi.',
            'tikets.*.harga.numeric' => 'Harga tiket harus berupa angka.',
            'tikets.*.harga.min' => 'Harga tiket tidak boleh kurang dari 0.',
            'tikets.*.stok.required' => 'Stok tiket wajib diisi.',
            'tikets.*.stok.integer' => 'Stok tiket harus berupa angka bulat.',
            'tikets.*.stok.min' => 'Stok tiket tidak boleh kurang dari 0.',
            'tikets.*.id.exists' => 'ID tiket tidak valid.',
        ];
    }
}
