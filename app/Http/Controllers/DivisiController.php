<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
   public function index()
   {
      $divisi = Divisi::all();
      return view('admin.divisi.index', compact('divisi'));
   }

   public function create()
   {
      return view('admin.divisi.create');
   }

   public function store(Request $request)
   {
      $request->validate([
         'nama_divisi' => 'required',
         'deskripsi' => 'nullable',
      ]);

      try {
         Divisi::create([
            'nama_divisi' => $request->nama_divisi,
            'deskripsi' => $request->deskripsi,
         ]);

         return redirect()->route('divisi.index')
            ->with('success', 'Divisi Berhasil Ditambahkan');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Divisi gagal ditambahkan!')
            ->withInput();
      }
   }

   public function edit($id)
   {
      $divisi = Divisi::findOrFail($id);
      return view('admin.divisi.edit', compact('divisi'));
   }

   public function update(Request $request, $id)
   {
      $request->validate([
         'nama_divisi' => 'required',
         'deskripsi' => 'nullable',
      ]);

      try {
         $divisi = Divisi::findOrFail($id);

         $divisi->update([
            'nama_divisi' => $request->nama_divisi,
            'deskripsi' => $request->deskripsi,
         ]);

         return redirect()->route('divisi.index')
            ->with('success', 'Data Berhasil Diperbarui');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Diperbarui!')
            ->withInput();
      }
   }

   public function destroy($id)
   {
      try {
         $divisi = Divisi::findOrFail($id);
         $divisi->delete();

         return redirect()->route('divisi.index')
            ->with('success', 'Data Berhasil Dihapus');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Dihapus!');
      }
   }
}
