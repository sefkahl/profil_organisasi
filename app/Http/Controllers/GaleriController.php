<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::all();

        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul_galeri'      => 'required|max:100',
            'gambar'            => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'keterangan'        => 'nullable',
            'tanggal_kegiatan'  => 'required|date',
            'status'            => 'required|in:Aktif,Tidak Aktif',
        ]);

        $data['gambar'] = $request->file('gambar')->store('gambar_galeri', 'public');

        Galeri::create($data);

        return redirect()->route('galeri.index')
            ->with('success', 'Data galeri berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $data = $request->validate([
            'judul_galeri'      => 'required|max:100',
            'gambar'            => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'keterangan'        => 'nullable',
            'tanggal_kegiatan'  => 'required|date',
            'status'            => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($galeri->gambar);

            $data['gambar'] = $request->file('gambar')->store('gambar_galeri', 'public');
        }

        $galeri->update($data);

        return redirect()->route('galeri.index')
            ->with('success', 'Data galeri berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        Storage::disk('public')->delete($galeri->gambar);

        $galeri->delete();

        return redirect()->route('galeri.index')
            ->with('success', 'Data galeri berhasil dihapus!');
    }
}
