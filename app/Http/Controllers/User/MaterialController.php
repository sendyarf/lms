<?php

namespace App\Http\Controllers\User;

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
        $materials = Material::all();
        return view('user.materials.index', compact('materials'));
    }

    /**
     * Menampilkan detail materi.
     */
    public function show(Material $material)
    {
        return view('user.materials.show', compact('material'));
    }
}