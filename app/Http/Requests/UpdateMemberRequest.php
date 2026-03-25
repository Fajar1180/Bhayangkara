<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $memberId = $this->route('member');

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . ($memberId?->user_id ?? 'NULL'),
            'nia_nis' => 'nullable|string|max:50|unique:members,nia_nis,' . ($memberId?->id ?? 'NULL'),
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'joined_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,alumni',
            'photo_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nia_nis.unique' => 'NIA/NIS sudah terdaftar.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'photo_path.image' => 'File harus berupa gambar.',
            'photo_path.mimes' => 'Format gambar harus JPEG, PNG, atau JPG.',
            'photo_path.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
