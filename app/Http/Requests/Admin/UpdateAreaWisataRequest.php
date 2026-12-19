<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAreaWisataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        return [
            'nama_area' => ['required', 'string', 'max:120'],
            'deskripsi_singkat' => ['required', 'string', 'max:255'],
            'deskripsi_lengkap' => ['nullable', 'string'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}