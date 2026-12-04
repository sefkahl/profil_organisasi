<?php

namespace App\Http\Controllers;

use App\Models\Header;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeaderController extends Controller
{
    public function index()
    {
        $header = Header::all();

        return view('admin.header.index', compact('header'));
    }

    public function create()
    {
        return view('admin.header.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_organisasi'  => 'required|max:100',
            'nama_universitas' => 'required|max:100',
            'judul_header'     => 'required|max:50',
            'deskripsi_header' => 'nullable|max:100',
            'gambar_header'    => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'gambar_profil'    => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'status'           => 'required|in:Aktif,Nonaktif',
        ], [
            'gambar_header.image'  => 'File gambar header harus berupa gambar.',
            'gambar_header.mimes'  => 'Gambar header harus berformat JPG, JPEG, atau PNG.',
            'gambar_header.max'    => 'Ukuran gambar header maksimal 5 MB.',
            'gambar_profil.image'  => 'File gambar profil harus berupa gambar.',
            'gambar_profil.mimes'  => 'Gambar profil harus berformat JPG, JPEG, atau PNG.',
            'gambar_profil.max'    => 'Ukuran gambar profil maksimal 5 MB.',
        ]);

        try {
            $data = $request->only([
                'nama_organisasi',
                'nama_universitas',
                'judul_header',
                'deskripsi_header',
                'status',
            ]);

            if ($request->hasFile('gambar_header')) {
                $data['gambar_header'] = $request->file('gambar_header')
                    ->store('gambar_header', 'public');
            }

            if ($request->hasFile('gambar_profil')) {
                $data['gambar_profil'] = $request->file('gambar_profil')
                    ->store('gambar_header', 'public');
            }

            Header::create($data);

            return redirect()->route('header.index')
                ->with('success', 'Data Berhasil Ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Data Gagal Ditambahkan!')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $header = Header::findOrFail($id);

        return view('admin.header.edit', compact('header'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_organisasi'  => 'required|max:100',
            'nama_universitas' => 'required|max:100',
            'judul_header'     => 'required|max:50',
            'deskripsi_header' => 'nullable|max:100',
            'gambar_header'    => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'gambar_profil'    => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'status'           => 'required|in:Aktif,Nonaktif',
        ], [
            'gambar_header.image'  => 'File gambar header harus berupa gambar.',
            'gambar_header.mimes'  => 'Gambar header harus berformat JPG, JPEG, atau PNG.',
            'gambar_header.max'    => 'Ukuran gambar header maksimal 5 MB.',
            'gambar_profil.image'  => 'File gambar profil harus berupa gambar.',
            'gambar_profil.mimes'  => 'Gambar profil harus berformat JPG, JPEG, atau PNG.',
            'gambar_profil.max'    => 'Ukuran gambar profil maksimal 5 MB.',
        ]);

        try {
            $header = Header::findOrFail($id);

            $data = $request->only([
                'nama_organisasi',
                'nama_universitas',
                'judul_header',
                'deskripsi_header',
                'status',
            ]);

            if ($request->hasFile('gambar_header')) {

                if ($header->gambar_header) {
                    Storage::disk('public')->delete($header->gambar_header);
                }

                $data['gambar_header'] = $request->file('gambar_header')
                    ->store('gambar_header', 'public');
            }

            if ($request->hasFile('gambar_profil')) {

                if ($header->gambar_profil) {
                    Storage::disk('public')->delete($header->gambar_profil);
                }

                $data['gambar_profil'] = $request->file('gambar_profil')
                    ->store('gambar_header', 'public');
            }

            $header->update($data);

            return redirect()->route('header.index')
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
            $header = Header::findOrFail($id);

            if ($header->gambar_header) {
                Storage::disk('public')->delete($header->gambar_header);
            }

            if ($header->gambar_profil) {
                Storage::disk('public')->delete($header->gambar_profil);
            }

            $header->delete();

            return redirect()->route('header.index')
                ->with('success', 'Data Berhasil Dihapus');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Data Gagal Dihapus!');
        }
    }
}
