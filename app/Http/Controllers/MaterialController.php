<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialCategory;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::with('category', 'creator')
            ->when(request('search'), function($query) {
                $query->where('title', 'like', '%' . request('search') . '%');
            })
            ->when(request('category_id'), function($query) {
                $query->where('category_id', request('category_id'));
            })
            ->latest()
            ->paginate(15);

        $categories = MaterialCategory::get();

        return view('materials.index', compact('materials', 'categories'));
    }

    public function create()
    {
        $user = Auth::user();

        if (!$user->isPembina() && !$user->isAdmin()) {
            abort(403);
        }

        $categories = MaterialCategory::get();
        return view('materials.create', compact('categories'));
    }

    public function store(StoreMaterialRequest $request)
    {
        $user = Auth::user();

        if (!$user->isPembina() && !$user->isAdmin()) {
            abort(403);
        }

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'created_by' => $user->id,
        ];

        // Handle file upload
        if ($request->hasFile('file_path')) {
            $path = $request->file('file_path')->store('materials', 'public');
            $data['file_path'] = $path;
        }

        // Handle external link
        if ($request->link) {
            $data['link'] = $request->link;
        }

        Material::create($data);

        return redirect()->route('materials.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function show(Material $material)
    {
        return view('materials.show', compact('material'));
    }

    public function edit(Material $material)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $material->created_by !== $user->id) {
            abort(403);
        }

        $categories = MaterialCategory::get();
        return view('materials.edit', compact('material', 'categories'));
    }

    public function update(UpdateMaterialRequest $request, Material $material)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $material->created_by !== $user->id) {
            abort(403);
        }

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
        ];

        // Handle file upload
        if ($request->hasFile('file_path')) {
            // Delete old file
            if ($material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }

            $path = $request->file('file_path')->store('materials', 'public');
            $data['file_path'] = $path;
        }

        // Handle external link
        if ($request->link) {
            $data['link'] = $request->link;
        }

        $material->update($data);

        return redirect()->route('materials.show', $material)->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $material->created_by !== $user->id) {
            abort(403);
        }

        // Delete file if exists
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return redirect()->route('materials.index')->with('success', 'Materi berhasil dihapus.');
    }

    public function download(Material $material)
    {
        if (!$material->file_path) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($material->file_path, $material->title . '.pdf');
    }
}
