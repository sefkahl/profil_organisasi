<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
   public function index()
   {
      $jabatan = Jabatan::all();
      return view('admin.jabatan.index', compact('jabatan'));
   }

   public function create()
   {
      return view('admin.jabatan.create');
   }

   public function store(Request $request)
   {
      $request->validate([
         'nama_jabatan' => 'required',
         'keterangan' => 'nullable',
      ]);

      try {
         Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan,
            'keterangan' => $request->keterangan,
         ]);

         return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan Berhasil Ditambahkan');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Jabatan Gagal Ditambahkan!')
            ->withInput();
      }
   }

   public function edit($id)
   {
      $jabatan = Jabatan::findOrFail($id);
      return view('admin.jabatan.edit', compact('jabatan'));
   }

   public function update(Request $request, $id)
   {
      $request->validate([
         'nama_jabatan' => 'required',
         'keterangan' => 'nullable',
      ]);

      try {
         $jabatan = Jabatan::findOrFail($id);

         $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
            'keterangan' => $request->keterangan,
         ]);

         return redirect()->route('jabatan.index')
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
         $jabatan = Jabatan::findOrFail($id);
         $jabatan->delete();

         return redirect()->route('jabatan.index')
            ->with('success', 'Data Berhasil Dihapus');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Dihapus!');
      }
   }
}
