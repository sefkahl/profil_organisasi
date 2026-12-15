<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
   public function index()
   {
      $agenda = Agenda::all();
      return view('admin.agenda.index', compact('agenda'));
   }

   public function create()
   {
      return view('admin.agenda.create');
   }

   public function store(Request $request)
   {
      $request->validate([
         'nama_agenda'       => 'required|max:100',
         'tanggal_mulai'     => 'required|date',
         'tanggal_selesai'   => 'nullable|date|after_or_equal:tanggal_mulai',
         'waktu_mulai'       => 'nullable',
         'waktu_selesai'     => 'nullable',
         'lokasi'            => 'nullable|max:100',
         'deskripsi'         => 'nullable',
         'warna'             => 'required|max:20',
         'status'            => 'required|in:Akan Datang,Sedang Berlangsung,Selesai',
      ]);

      try {
         $data = $request->only([
            'nama_agenda',
            'tanggal_mulai',
            'tanggal_selesai',
            'waktu_mulai',
            'waktu_selesai',
            'lokasi',
            'deskripsi',
            'warna',
            'status',
         ]);

         Agenda::create($data);

         return redirect()->route('agenda.calender')
            ->with('success', 'Agenda Berhasil Di Tambahkan');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Agenda Gagal Di Tambahkan!')->withInput();
      }
   }

   public function edit($id)
   {
      $agenda = Agenda::findOrFail($id);
      return view('admin.agenda.edit', compact('agenda'));
   }

   public function update(Request $request, $id)
   {
      $request->validate([
         'nama_agenda'       => 'required|max:100',
         'tanggal_mulai'     => 'required|date',
         'tanggal_selesai'   => 'nullable|date|after_or_equal:tanggal_mulai',
         'waktu_mulai'       => 'nullable',
         'waktu_selesai'     => 'nullable',
         'lokasi'            => 'nullable|max:100',
         'deskripsi'         => 'nullable',
         'warna'             => 'required|max:20',
         'status'            => 'required|in:Akan Datang,Sedang Berlangsung,Selesai',
      ]);

      try {
         $agenda = Agenda::findOrFail($id);
         $data = $request->only([
            'nama_agenda',
            'tanggal_mulai',
            'tanggal_selesai',
            'waktu_mulai',
            'waktu_selesai',
            'lokasi',
            'deskripsi',
            'warna',
            'status',
         ]);

         $agenda->update($data);

         return redirect()->route('agenda.calender')->with('success', 'Data Agenda Berhasil Di Ubah');
      } catch (\Exception $e) {
         return redirect()->back()->with('error', 'Data Agenda Gagal Di Perbarui')->withInput();
      }
   }

   public function destroy($id)
   {
      try {
         $agenda = Agenda::findOrFail($id);
         $agenda->delete();

         return redirect()->route('agenda.index')
            ->with('success', 'Data Agenda Berhasil Di Hapus');
      } catch (\Exception $e) {
         return redirect()->back()
            ->with('error', 'Data Agenda Gagal Di Hapus!');
      }
   }
   public function calender()
   {
      $agenda = Agenda::orderBy('tanggal_mulai', 'asc')->limit(10)->get();

      return view('admin.agenda.calender', compact('agenda'));
   }

   public function events()
   {
      $agenda = Agenda::all();


      $data = [];

      foreach ($agenda as $item) {
         $data[] = [
            'title' => $item->nama_agenda,
            'start' => $item->tanggal_mulai,
            'end' => $item->tanggal_selesai
               ? \Carbon\Carbon::parse($item->tanggal_selesai)->addDay()->toDateString()
               : null,
            'backgroundColor' => $item->warna,
            'borderColor' => $item->warna,
            'allDay' => true
         ];
      }

      return response()->json($data);
   }
}
