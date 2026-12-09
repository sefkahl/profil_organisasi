<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use Illuminate\Http\Request;

class ProgramKerjaController extends Controller
{
   public function index()
   {
      $program_kerja = ProgramKerja::all();
      return view('admin.program-kerja.index', compact('program_kerja'));
   }

   public function create()
   {
      return view('admin.program-kerja.create');
   }

   public function store(Request $request)
   {
      $request->validate([
         'nama_program'        => 'required|max:100',
         'deskripsi'           => 'nullable|max:5000',
         'tujuan'              => 'nullable|max:5000',
         'tanggal_pelaksanaan' => 'nullable|date',
         'lokasi'              => 'nullable|max:100',
         'status'              => 'required|in:Direncanakan,Berlangsung,Selesai',
      ]);

      try {
         $data = $request->only([
            'nama_program',
            'deskripsi',
            'tujuan',
            'tanggal_pelaksanaan',
            'lokasi',
            'status',
         ]);

         ProgramKerja::create($data);

         return redirect()->route('program-kerja.index')
            ->with('success', 'Data Berhasil Di Tambahkan');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Tambahkan!')->withInput();
      }
   }

   public function edit($id)
   {
      $program_kerja = ProgramKerja::findOrFail($id);
      return view('admin.program-kerja.edit', compact('program_kerja'));
   }

   public function update(Request $request, $id)
   {
      $request->validate([
         'nama_program'        => 'required|max:100',
         'deskripsi'           => 'nullable|max:5000',
         'tujuan'              => 'nullable|max:5000',
         'tanggal_pelaksanaan' => 'nullable|date',
         'lokasi'              => 'nullable|max:100',
         'status'              => 'required|in:Direncanakan,Berlangsung,Selesai',
      ]);

      try {
         $program_kerja = ProgramKerja::findOrFail($id);

         $data = $request->only([
            'nama_program',
            'deskripsi',
            'tujuan',
            'tanggal_pelaksanaan',
            'lokasi',
            'status',
         ]);

         $program_kerja->update($data);

         return redirect()->route('program-kerja.index')
            ->with('success', 'Data Berhasil Di Ubah');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Perbarui')->withInput();
      }
   }

   public function delete($id)
   {
      try {
         $program_kerja = ProgramKerja::findOrFail($id);
         $program_kerja->delete();

         return redirect()->route('program-kerja.index')
            ->with('success', 'Data Berhasil Di Hapus');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Hapus!');
      }
   }
}
