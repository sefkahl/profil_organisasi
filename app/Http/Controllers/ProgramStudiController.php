<?php
namespace App\Http\Controllers;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
class ProgramStudiController extends Controller { 
      public function index()  {
         $prodi = ProgramStudi::all();
         return view('admin.programstudi.index', compact('prodi')); 
         }
      public function create() {
         return view('admin.programstudi.create'); 
         }
      public function store(Request $request) {
         $request->validate(['program_studi' => 'required',]);

      try {
         ProgramStudi::create(['program_studi' => $request->program_studi,]);
         return redirect()->route('programstudi.index')
         ->with('success', 'Data Berhasil Ditambahkan');

      } catch (\Exception $e) {
         return redirect()->back()
         ->with('error', 'Data Gagal Ditambahkan!') ->withInput();
         }   
}

   public function edit($id) {
         $prodi = ProgramStudi::findOrFail($id);
         return view('admin.programstudi.edit', compact('prodi'));
   }

   public function update(Request $request, $id)
         {
         $request->validate(['program_studi' => 'required', ]);

      try {
         $prodi = ProgramStudi::findOrFail($id);
         $prodi->update(['program_studi' => $request->program_studi,]);

         return redirect()->route('programstudi.index')
         ->with('success', 'Data Berhasil Diperbarui');

         } 
   catch (\Exception $e) 
         {
         return redirect()->back()
         ->with('error', 'Data Gagal Diperbarui!')->withInput();
         }
      }
      public function destroy($id)
{
    try {
        $prodi = ProgramStudi::findOrFail($id);

        $prodi->delete();

        return redirect()->route('programstudi.index')
            ->with('success', 'Data Berhasil Dihapus');

    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Data Gagal Dihapus!');
    }
}
}
