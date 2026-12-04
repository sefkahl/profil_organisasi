<?php
namespace App\Http\Controllers;
use App\Models\Header;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class HeaderController extends Controller
{
   public function index() {
      $header = Header::all();
      return view('admin.header.index', compact('header'));
   }
   public function create() {
      return view('admin.header.create');
   }
   public function store(Request $request) {
      $request->validate([
         'nama_organisasi'  => 'required',
         'nama_universitas' => 'required',
         'judul_header'     => 'required',
         'deskripsi_header' => 'nullable',
         'gambar_header'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
         'gambar_profil'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
         'status'           => 'required|in:Aktif,Nonaktif',
      ]);

      try {
         $data = $request->only([
            'nama_organisasi',
            'nama_universitas',
            'judul_header',
            'deskripsi_header',
            'gambar_header',
            'profil_header',
            'status',
         ]);

         if ($request->hasFile('gambar_header')) {
            $data['gambar_header'] = $request->file('gambar_header')
            ->store('gambar_header', 'public');
         }

         Header::create($data);
         return redirect()->route('header.index')
         ->with('success', 'Data Berahasil Ditmabahkan');
      } 

      catch (\Exception $e) {
         return redirect()->back()
         ->with('error', 'Data Gagal Ditambahkan!')
         ->withInput();
      }
   }

   public function edit($id) {
      $header = Header::findOrFail($id);
      return view('admin.header.edit', compact('header'));
   }

   public function update(Request $request, $id){
      $request->validate([
         'nama_organisasi'      => 'required|max:100',
         'nama_universitas'     => 'required|max:100',
         'judul_header'         => 'required|max:50',
         'deskripsi_header'     => 'required|max:100',
         'gambar_header'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
         'gambar_profil'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
         'status'               => 'required|in:Aktif,Nonaktif',
      ]);

      try {
         $header = Header::FindOrFail($id);
         $data   = $request->only([
         'nama_organisasi',
         'nama_universitas',
         'jdudul_header',
         'deskripsi_header',
         'gambar_header',
         'gambar_profil',
         'status',   
         ]);  

         if ($header->gambar_header) {
            Storage::disk('public')->delete($header->gambar_header);
         }
         $header->delete();
         return redirect()->route('header.index')
         ->with('success', 'Data Berhasil Di Hapus');
      }
      catch (\Exception $e) {
         return redirect()->back()
         -with('error', 'Data Gagal Di Hapus!');
      }
   }
}