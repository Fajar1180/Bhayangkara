<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isPembina() || auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'event_id' => 'required|exists:events,id',
            'member_id' => 'required|exists:members,id',
            'discipline' => 'required|integer|min:0|max:100',
            'activeness' => 'required|integer|min:0|max:100',
            'cooperation' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'event_id.required' => 'Kegiatan wajib dipilih.',
            'event_id.exists' => 'Kegiatan tidak ditemukan.',
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota tidak ditemukan.',
            'discipline.required' => 'Nilai disiplin wajib diisi.',
            'discipline.integer' => 'Nilai disiplin harus berupa angka.',
            'discipline.min' => 'Nilai disiplin minimal 0.',
            'discipline.max' => 'Nilai disiplin maksimal 100.',
            'activeness.required' => 'Nilai keaktifan wajib diisi.',
            'activeness.integer' => 'Nilai keaktifan harus berupa angka.',
            'activeness.min' => 'Nilai keaktifan minimal 0.',
            'activeness.max' => 'Nilai keaktifan maksimal 100.',
            'cooperation.required' => 'Nilai kerjasama wajib diisi.',
            'cooperation.integer' => 'Nilai kerjasama harus berupa angka.',
            'cooperation.min' => 'Nilai kerjasama minimal 0.',
            'cooperation.max' => 'Nilai kerjasama maksimal 100.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
