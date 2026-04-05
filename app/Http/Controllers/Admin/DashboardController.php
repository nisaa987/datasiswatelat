<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Petugas;
use App\Models\Keterlambatan;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
public function dashboard()
{
    // ===== DATA LAMA =====
    $kelas = Kelas::withCount('siswa')->get();
    $totalKelas = $kelas->count();
    $totalSiswa = Siswa::count();
    $totalPetugas = Petugas::count();

    $topKelas = Kelas::withCount('siswa')
        ->orderByDesc('siswa_count')
        ->take(5)
        ->get();

    // ===== DATA BARU: KETERLAMBATAN PER HARI =====
    $keterlambatanPerHari = Keterlambatan::with('siswa.kelas')
        ->orderBy('tanggal', 'desc')
        ->get()
        ->groupBy('tanggal');

    return view('admin.dashboard', compact(
        'kelas',
        'totalKelas',
        'totalSiswa',
        'totalPetugas',
        'topKelas',
        'keterlambatanPerHari'
    ));
}

    /**
     * HALAMAN DATA SISWA
     */
    public function dataSiswa()
    {
        $kelas = Kelas::all();
        return view('admin.data-siswa', compact('kelas'));
    }

    /**
     * DETAIL KELAS
     */
    public function kelasDetail($id)
    {
        $kelas = Kelas::with(['siswa'])->findOrFail($id);
        return view('admin.kelas-detail', compact('kelas'));
    }

    public function dataPetugas()
    {
        $petugas = Petugas::all();
        return view('admin.petugas', compact('petugas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:100',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->nama_kelas = $request->nama_kelas;
        $kelas->save();

        return redirect()->route('admin.siswa')
            ->with('success', 'Kelas berhasil diupdate');
    }
}
