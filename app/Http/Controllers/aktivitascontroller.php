<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    public function index()
    {
        $data = Aktivitas::all();
        return view('aktivitas.index', compact('data'));
    }

    public function create()
    {
        return view('aktivitas.create');
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'nama_aktivitas' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'tanggal' => 'required|date',
    ]);

    $data['status'] = $request->has('status') ? 'Selesai' : 'Belum Selesai';

    Aktivitas::create($data);
    return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil ditambahkan!');
}


    public function edit($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.edit', compact('aktivitas'));
    }

    public function update(Request $request, $id)
{
    $aktivitas = Aktivitas::findOrFail($id);

    $data = $request->validate([
        'nama_aktivitas' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'tanggal' => 'required|date',
    ]);

    $data['status'] = $request->has('status') ? 'Selesai' : 'Belum Selesai';

    $aktivitas->update($data);

    return redirect()->route('aktivitas.index')
                     ->with('success', 'Aktivitas berhasil diperbarui!');
}


    public function destroy($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')
            ->with('success', 'Aktivitas berhasil dihapus!');
    }

}
