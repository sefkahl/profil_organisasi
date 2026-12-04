<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengurusController extends Controller
{
    public function index()
    {
        $pengurus = Pengurus::all();

        return view('admin.pengurus.index', compact('pengurus'));
    }

    public function create()
    {
        $prodi = ProgramStudi::all();
        $divisi = Divisi::all();
        $jabatan = Jabatan::all();

        return view('admin.pengurus.create', compact(
            'prodi',
            'divisi',
            'jabatan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'      => 'required|max:100',
            'nim'               => 'required|max:15|unique:tbl_pengurus,nim',
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'program_studi_id'  => 'required|integer|exists:tbl_prodi,id',
            'divisi_id'         => 'required|integer|exists:tbl_divisi,id',
            'jabatan_id'        => 'required|integer|exists:tbl_jabatan,id',
            'angkatan'          => 'required|digits:4',
            'status'            => 'required|in:Aktif,Nonaktif',
            'no_hp'             => 'required|max:15',
        ]);

        try {
            $data = $request->only([
                'nama_lengkap',
                'nim',
                'program_studi_id',
                'divisi_id',
                'jabatan_id',
                'angkatan',
                'status',
                'no_hp'
            ]);

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')
                    ->store('foto-pengurus', 'public');
            }

            Pengurus::create($data);

            return redirect()->route('pengurus.index')
                ->with('success', 'Pengurus Berhasil Ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Pengurus Gagal Ditambahkan!')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $pengurus = Pengurus::findOrFail($id);

        $prodi = ProgramStudi::all();
        $divisi = Divisi::all();
        $jabatan = Jabatan::all();

        return view('admin.pengurus.edit', compact(
            'pengurus',
            'prodi',
            'divisi',
            'jabatan'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap'      => 'required|max:100',
            'nim'               => 'required|max:15|unique:tbl_pengurus,nim,' . $id,
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'program_studi_id'  => 'required|integer|exists:tbl_prodi,id',
            'divisi_id'         => 'required|integer|exists:tbl_divisi,id',
            'jabatan_id'        => 'required|integer|exists:tbl_jabatan,id',
            'angkatan'          => 'required|digits:4',
            'status'            => 'required|in:Aktif,Nonaktif',
            'no_hp'             => 'required|max:15',
        ]);

        try {
            $pengurus = Pengurus::findOrFail($id);

            $data = $request->only([
                'nama_lengkap',
                'nim',
                'program_studi_id',
                'divisi_id',
                'jabatan_id',
                'angkatan',
                'status',
                'no_hp',
            ]);

            if ($request->hasFile('foto')) {

                if ($pengurus->foto) {
                    Storage::disk('public')->delete($pengurus->foto);
                }

                $data['foto'] = $request->file('foto')->store('foto-pengurus', 'public');
            }

            $pengurus->update($data);

            return redirect()->route('pengurus.index')->with('success', 'Data Berhasil Diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data Gagal Diperbarui!')
                ->withInput();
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
                ->with('success', 'Data Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Data Gagal Dihapus!');
        }
    }
}
