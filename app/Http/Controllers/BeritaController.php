<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
   public function index()
   {
      $berita = Berita::all();
      return view('admin.berita.index', compact('berita'));
   }

   public function create()
   {
      return view('admin.berita.create');
   }

   public function store(Request $request)
   {
      $request->validate([
         'judul_berita'       => 'required|max:20',
         'isi_berita'         => 'required|max:300',
         'penulis'            => 'nullable|max:30',
         'tanggal_publikasi'  => 'required|date',
         'status'             => 'required|in:Draft,Publikasi',
         'gambar'             => 'nullable|image|mimes:jpg,png,jpeg|max:5120',
      ]);

      try {
         $data = $request->only([
            'judul_berita',
            'isi_berita',
            'penulis',
            'tanggal_publikasi',
            'status',
         ]);

         if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
               ->store('gambar_berita', 'public');
         }

         Berita::create($data);
         return redirect()->route('berita.index')
            ->with('success', 'Data Berhasil Di Tambahkan');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Tambahkan!')->withInput();
      }
   }

   public function edit($id)
   {
      $berita = Berita::findOrFail($id);
      return view('admin.berita.edit', compact('berita'));
   }

   public function update(Request $request, $id)
   {
      $request->validate([
         'judul_berita'       => 'required|max:20',
         'isi_berita'         => 'required|max:300',
         'penulis'            => 'nullable|max:30',
         'tanggal_publikasi'  => 'required|date',
         'status'             => 'required|in:Draft,Publikasi',
         'gambar'             => 'nullable|image|mimes:jpg,png,jpeg|max:5120',
      ]);

      try {
         $berita = Berita::findOrFail($id);
         $data = $request->only([
            'judul_berita',
            'isi_berita',
            'penulis',
            'tanggal_publikasi',
            'status',
         ]);

         if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
               Storage::disk('public')->delete($berita->gambar);
            }

            $data['gambar'] = $request->file('gambar')
               ->store('gambar_berita', 'public');
         }

         $berita->update($data);

         return redirect()->route('berita.index')
            ->with('success', 'Data Berhasil Di Ubah');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Perbarui')->withInput();
      }
   }

   public function destroy($id)
   {
      try {
         $berita = Berita::findOrFail($id);

         if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
         }

         $berita->delete();

         return redirect()->route('berita.index')
            ->with('success', 'Data Berhasil Di Hapus');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Hapus!');
      }
   }
}
