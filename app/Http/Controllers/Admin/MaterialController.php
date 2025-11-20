<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Menampilkan daftar materi.
     */
    public function index()
    {
        $materials = Material::latest()->paginate(9);
        return view('admin.materials.index', compact('materials'));
    }

    /**
     * Menampilkan form untuk membuat materi.
     */
    public function create()
    {
        return view('admin.materials.create');
    }

    /**
     * Menyimpan materi baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|url',
        ]);

        // Extract YouTube video ID
        $videoId = $this->getYouTubeId($request->content);
        if (!$videoId) {
            return back()->withErrors(['content' => 'URL YouTube tidak valid'])->withInput();
        }

        Material::create([
            'title' => $request->title,
            'description' => $request->description,
            'content' => $videoId,
        ]);

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil dibuat!');
    }

    /**
     * Menampilkan detail materi.
     */
    public function show(Material $material)
    {
        return view('admin.materials.show', compact('material'));
    }

    /**
     * Menampilkan form untuk mengedit materi.
     */
    public function edit(Material $material)
    {
        return view('admin.materials.edit', compact('material'));
    }

    /**
     * Menyimpan perubahan pada materi.
     */
    public function update(Request $request, Material $material)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|url',
        ]);

        // Extract YouTube video ID
        $videoId = $this->getYouTubeId($request->content);
        if (!$videoId) {
            return back()->withErrors(['content' => 'URL YouTube tidak valid'])->withInput();
        }

        $material->update([
            'title' => $request->title,
            'description' => $request->description,
            'content' => $videoId,
        ]);

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil diperbarui!');
    }

    /**
     * Menghapus materi.
     */
    public function destroy(Material $material)
    {
        $material->delete();
        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil dihapus!');
    }

    /**
     * Extract YouTube video ID from URL
     */
    private function getYouTubeId($url)
    {
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
}