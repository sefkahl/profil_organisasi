<?php
namespace App\Http\Controllers;
use App\Models\Pengurus;
use App\Models\ProgramStudi;
use App\Models\Divisi;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class PengurusController extends Controller
{
   public function index()
   {
      $pengurus = Pengurus::all();
      return view('admin.pengurus.index', compact('pengurus'));
   }
   public function cetak()
   {
      $pengurus = Pengurus::get();
      return view('admin.pengurus.cetak', compact('pengurus'));
   }
   public function create()
   {
      $prodi      = ProgramStudi::all();
      $divisi     = Divisi::all();
      $jabatan    = Jabatan::all();
      return view('admin.pengurus.create', compact('prodi', 'divisi', 'jabatan'));
   }
   public function store(Request $request)
   {
      $request->validate([
         'nama_lengkap'     => 'required|max:100',
         'nim'              => 'required|unique:tbl_pengurus,nim',
         'foto'             => 'nullable|image|mimes:jpg,png,jpeg|max:5120',
         'no_hp'            => 'nullable|max:15',
         'program_studi_id' => 'required|exists:tbl_prodi,id',
         'divisi_id'        => 'required|exists:tbl_divisi,id',
         'jabatan_id'       => 'required|exists:tbl_jabatan,id',
         'angkatan'         => 'required|numeric',
         'url_tiktok'       => 'nullable|url|max:200',
         'url_instagram'    => 'nullable|url|max:200',
         'url_facebook'     => 'nullable|url|max:200',
         'status'           => 'required',
      ]);
      try {
         $data = $request->only([
            'nama_lengkap',
            'nim',
            'no_hp',
            'program_studi_id',
            'divisi_id',
            'jabatan_id',
            'angkatan',
            'url_tiktok',
            'url_instagram',
            'url_facebook',
            'status',
         ]);
         if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
               ->store('foto-pengurus', 'public');
         }
         Pengurus::create($data);
         return redirect()->route('pengurus.index')
            ->with('success', 'Data Berhasil Di Tambahkan');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Tambahkan!')->withInput();
      }
   }
   public function edit($id)
   {
      $pengurus   = Pengurus::findOrFail($id);
      $prodi      = ProgramStudi::all();
      $divisi     = Divisi::all();
      $jabatan    = Jabatan::all();

      return view('admin.pengurus.edit', compact('pengurus', 'prodi', 'divisi', 'jabatan'));
   }
   public function update(Request $request, $id)
   {
      $request->validate([
         'nama_lengkap'     => 'required|max:100',
         'nim'              => 'required|unique:tbl_pengurus,nim,' . $id,
         'foto'             => 'nullable|image|mimes:jpg,png,jpeg|max:5120',
         'no_hp'            => 'nullable|max:15',
         'program_studi_id' => 'required|exists:tbl_prodi,id',
         'divisi_id'        => 'required|exists:tbl_divisi,id',
         'jabatan_id'       => 'required|exists:tbl_jabatan,id',
         'angkatan'         => 'required|numeric',
         'url_tiktok'       => 'nullable|url|max:200',
         'url_instagram'     => 'nullable|url|max:200',
         'url_facebook'     => 'nullable|url|max:200',
         'status'           => 'required',
      ]);
      

      try {
         $pengurus = Pengurus::findOrFail($id);

         $data = $request->only([
            'nama_lengkap',
            'nim',
            'no_hp',
            'program_studi_id',
            'divisi_id',
            'jabatan_id',
            'angkatan',
            'url_tiktok',
            'url_instagram',
            'url_facebook',
            'status',
         ]);
         if ($request->hasFile('foto')) {
            if ($pengurus->foto) {
               Storage::disk('public')->delete($pengurus->foto);
            }
            $data['foto'] = $request->file('foto')
               ->store('foto-pengurus', 'public');
         }
         $pengurus->update($data);
         return redirect()->route('pengurus.index')
            ->with('success', 'Data Berhasil Di Ubah');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Perbarui')->withInput();
      }
   }
   public function destroy($id)
   {
      try {
         $pengurus = Pengurus::findOrFail($id);

         if ($pengurus->foto) {
            Storage::disk('public')->delete($pengurus->foto);
         }
         $pengurus->delete();
         return redirect()->route('pengurus.index')
            ->with('success', 'Data Berhasil Di Hapus');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Hapus!');
      }
   }
}
