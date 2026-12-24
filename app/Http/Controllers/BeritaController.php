<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $berita = Berita::orderBy('created_at', 'desc')->get();
        return view('berita.index', compact('berita'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('berita.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'judul_berita' => 'required|string|max:255|unique:beritas,judul_berita',
            'isi' => 'required|string',
            'author' => 'required|string|max:255',
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFile = $foto->hashName();
            $foto->storeAs('images/berita', $namaFile, 'public');
        }

        $data = [
            'foto' => $namaFile,
            'judul_berita' => $request->judul_berita,
            'slug' => Str::slug($request->judul_berita, '-'),
            'isi' => $request->isi,
            'author' => $request->author,
        ];

        Berita::create($data);
        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('berita.show', compact('berita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('berita.edit', compact('berita'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'judul_berita' => 'required|string|max:255|unique:beritas,judul_berita',
            'isi' => 'required|string',
            'author' => 'required|string|max:255',
        ]);

        $berita = Berita::where('slug', $slug)->firstOrFail();

        if ($request->hasFile('foto')) {
            if ($berita->foto) {
                Storage::delete('public/images/berita/' . $berita->foto);
            }

            $foto = $request->file('foto');
            $namaFile = $foto->hashName();
            $foto->storeAs('images/berita', $namaFile, 'public');
            $berita->foto = $namaFile;
        }

        $berita->judul_berita = $request->judul_berita;
        $berita->slug = Str::slug($request->judul_berita, '-');
        $berita->isi = $request->isi;
        $berita->author = $request->author;
        $berita->save();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();

        if ($berita->foto) {
            Storage::delete('public/images/berita/' . $berita->foto);
        }

        $berita->delete();
        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
