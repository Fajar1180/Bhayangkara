<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isPembina() || auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:material_categories,id',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // max 10MB
            'link' => 'nullable|url',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul materi wajib diisi.',
            'category_id.required' => 'Kategori materi wajib dipilih.',
            'category_id.exists' => 'Kategori materi tidak ditemukan.',
            'file_path.file' => 'File harus berupa file yang valid.',
            'file_path.mimes' => 'Format file harus PDF, DOC, DOCX, XLS, atau XLSX.',
            'file_path.max' => 'Ukuran file maksimal 10MB.',
            'link.url' => 'Format link tidak valid.',
        ];
    }
}
