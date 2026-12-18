<?php

namespace App\Http\Controllers;

use App\Models\CourseClass;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    private const ALLOWED = 'pdf,docx,pptx,xlsx,jpg,jpeg,png,zip';

    public function index(CourseClass $class)
    {
        Gate::authorize('view', $class);

        return view('materials.index', [
            'class' => $class,
            'materials' => $class->materials()->latest()->get(),
        ]);
    }

    public function create(CourseClass $class)
    {
        Gate::authorize('create', [Material::class, $class]);

        return view('materials.create', ['class' => $class]);
    }

    public function store(Request $request, CourseClass $class)
    {
        Gate::authorize('create', [Material::class, $class]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimes:'.self::ALLOWED, 'max:5120'],
        ], [
            'file.max' => 'File tidak boleh lebih dari 5 MB.',
            'file.mimes' => 'Format file tidak didukung. Gunakan PDF, DOCX, PPTX, XLSX, JPG, PNG, atau ZIP.',
        ]);

        $file = $request->file('file');
        $path = $file->store('materials', 'local');

        $class->materials()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()->route('materials.index', $class)->with('status', 'Materi diunggah.');
    }

    public function edit(Material $material)
    {
        Gate::authorize('update', $material);

        return view('materials.edit', [
            'material' => $material,
            'class' => $material->courseClass,
        ]);
    }

    public function update(Request $request, Material $material)
    {
        Gate::authorize('update', $material);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
        ]);

        $material->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('materials.index', $material->course_class_id)
            ->with('status', 'Materi diperbarui.');
    }

    public function destroy(Material $material)
    {
        Gate::authorize('delete', $material);

        $classId = $material->course_class_id;
        Storage::disk('local')->delete($material->file_path);
        $material->delete();

        return redirect()->route('materials.index', $classId)->with('status', 'Materi dihapus.');
    }

    public function download(Material $material)
    {
        Gate::authorize('download', $material);

        if (! Storage::disk('local')->exists($material->file_path)) {
            abort(404, 'File materi tidak ditemukan.');
        }

        return Storage::disk('local')->download($material->file_path, $material->original_name);
    }
}
