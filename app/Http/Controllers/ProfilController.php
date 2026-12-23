<?php
namespace App\Http\Controllers;
use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ProfilController extends Controller
{
   public function index()
   {
      $profil = Profil::all();
      return view('admin.profil-organisasi.index', compact('profil'));
   }
   public function create()
   {
      return view('admin.profil-organisasi.create');
   }
   public function store(Request $request)
   {
      $request->validate([
         'sejarah'      => 'required|max:5000',
         'visi'         => 'required|max:2000',
         'misi'         => 'required|max:2000',
         'tujuan'       => 'required|max:2000',
         'foto'         => 'nullable|image|mimes:jpg,png,jpeg|max:5210',
         'foto_sejarah' => 'nullable|image|mimes:jpg,png,jpeg|max:5210',
      ]);

      try {
         $data = $request->only([
            'sejarah',
            'visi',
            'misi',
            'tujuan',

         ]);
         if ($request->hasFile('foto')) {
            $namaFoto = date('YmdHis') .'.'. $request->file('foto')->extension();
            $data['foto'] = $request->file('foto')
               ->storeAs('img_tentang_kami/foto_header', $namaFoto, 'public');
         }
         if ($request->hasFile('foto_sejarah')) {
            $namaFoto = date('YmdHis') . '.' . $request->file('foto_sejarah')->extension();
            $data['foto_sejarah'] = $request->file('foto_sejarah')
               ->storeAs('img_tentang_kami/foto_sejarah', $namaFoto, 'public');
         }

         Profil::create($data);
   
         return redirect()->route('profil-organisasi.index')
            ->with('success', 'Data Berhasil Di Tambahkan');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Tambahkan!')->withInput();
      }
   }

   public function edit($id)
   {
      $profil = Profil::findOrFail($id);
      return view('admin.profil-organisasi.edit', compact('profil'));
   }

   public function update(Request $request, $id)
   {
      $request->validate([
         'sejarah'      => 'required|max:5000',
         'visi'         => 'required|max:2000',
         'misi'         => 'required|max:2000',
         'tujuan'       => 'required|max:2000',
         'foto'         => 'nullable|image|mimes:jpg,png,jpeg|max:5210',
         'foto_sejarah' => 'nullable|image|mimes:jpg,png,jpeg|max:5210',
      ]);

      try {
         $profil = Profil::findOrFail($id);
         $data   = $request->only([
            'sejarah',
            'visi',
            'misi',
            'tujuan',
         ]);
         if ($request->hasFile('foto')) {
            if ($profil->foto) {
               Storage::disk('public')->delete($profil->foto);
            }
              $namaFoto = date('YmdHis') . '.' . $request->file('foto')->extension();
            $data['foto'] = $request->file('foto')
               ->storeAs('img_tentang_kami/foto_header', $namaFoto, 'public');
         }
          if ($request->hasFile('foto_sejarah')) {
            if ($profil->foto_sejarah) {
               Storage::disk('public')->delete($profil->foto_sejarah);
            }
              $namaFoto = date('YmdHis') . '.' . $request->file('foto_sejarah')->extension();
              $data['foto_sejarah'] = $request->file('foto_sejarah')
               ->storeAs('img_tentang_kami/foto_sejarah', $namaFoto, 'public');
          }
         $profil->update($data);

         return redirect()->route('profil-organisasi.index')
            ->with('success', 'Data Berhasil Di Ubah');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Perbarui')->withInput();
      }
   }
   public function destroy($id)
   {

      try {
         $profil = Profil::findOrFail($id);

         if ($profil->foto) {
            Storage::disk('public')->delete($profil->foto);
         }
         if ($profil->foto_sejarah) {
            Storage::disk('public')->delete($profil->foto_sejarah);
         }

         $profil->delete();

         return redirect()->route('profil-organisasi.index')
            ->with('success', 'Data Berhasil Di Hapus');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Gagal Di Hapus!');
      }
   }
}