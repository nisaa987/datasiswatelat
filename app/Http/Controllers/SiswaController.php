<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis', // ✅ NIS TIDAK BOLEH SAMA
            'kelas_id' => 'required'
        ]);

        Siswa::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas_id' => $request->kelas_id,
        ]);

        return back()->with('success', 'Siswa berhasil ditambahkan');
    }

    // ✅ HAPUS SISWA
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return back()->with('success', 'Siswa berhasil dihapus');
    }

    // ✅ CETAK STRUK SISWA
    public function cetak($id)
    {
        $siswa = Siswa::with('kelas')->findOrFail($id);
        return view('siswa.cetak', compact('siswa'));
    }

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt',
        'kelas_id' => 'required'
    ]);

    $file = fopen($request->file('file')->getRealPath(), 'r');

    while (($row = fgetcsv($file, 0, ";")) !== false) {

        $nama = trim($row[2] ?? ''); // 👉 kolom C
        $nis  = trim($row[4] ?? ''); // 👉 kolom E
        $nisn = trim($row[5] ?? ''); // 👉 kolom F

        if ($nama == '' || (!is_numeric($nis) && !is_numeric($nisn))) continue;
        $nis_final = is_numeric($nis) ? $nis : $nisn;

        if (strlen($nis_final) < 6) continue;
        if (Siswa::where('nis', $nis_final)->exists()) continue;

        Siswa::create([
            'nama' => $nama,
            'nis' => $nis_final,
            'kelas_id' => $request->kelas_id
        ]);
    }

    fclose($file);

    return back()->with('success', 'Data siswa berhasil diimport');
}
}
