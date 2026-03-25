<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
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
            'status' => 'required|in:hadir,izin,sakit,alpa',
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
            'status.required' => 'Status kehadiran wajib dipilih.',
            'status.in' => 'Status kehadiran tidak valid.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
