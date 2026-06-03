<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use Illuminate\Http\Request;

class MasyarakatController extends Controller
{

    public function index()
    {
        $masyarakats = Masyarakat::all();
        return view('masyarakat.index', compact('masyarakats'));
    }

    public function show(Masyarakat $masyarakat): Masyarakat
    {
        $masyarakat = Masyarakat::with('keluhans')->where('id',$masyarakat->id)->first();
        return $masyarakat;
    }

    public function create()
    {
        return view('masyarakat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kk'      => 'nullable|numeric',
            'nomor_ktp'     => 'required|numeric|unique:masyarakats,nomor_ktp',
            'nama'          => 'required|string|max:255',
            'alamat'        => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-Laki,Perempuan',
        ]);

        Masyarakat::create($validated);

        return redirect()->route('masyarakat.index')
                        ->with('success', 'Data warga ' . $request->nama . ' berhasil disimpan!');
    }

    public function edit($id)
    {
        // Cari data berdasarkan ID, kalau tidak ada akan otomatis error 404
        $masyarakat = Masyarakat::findOrFail($id);

        // Kirim data ke view edit
        return view('masyarakat.edit', compact('masyarakat'));
    }
    public function update(Request $request, $id)
    {
        // Cari data yang ingin di-update
        $masyarakat = Masyarakat::findOrFail($id);

        $validated = $request->validate([
            'nomor_kk'      => 'nullable|numeric',
            'nomor_ktp'     => 'required|numeric|unique:masyarakats,nomor_ktp,' . $id,
            'nama'          => 'required|string|max:255',
            'alamat'        => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-Laki,Perempuan',
        ]);

        // Simpan perubahan
        $masyarakat->update($validated);

        return redirect()->route('masyarakat.index')
                         ->with('success', 'Data warga ' . $request->nama . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // Cari data yang ingin dihapus
        $masyarakat = Masyarakat::findOrFail($id);

        // Simpan nama untuk pesan sukses
        $nama = $masyarakat->nama;

        // Hapus data
        $masyarakat->delete();

        return redirect()->route('masyarakat.index')
                         ->with('success', 'Data warga ' . $nama . ' berhasil dihapus!');
    }
}
