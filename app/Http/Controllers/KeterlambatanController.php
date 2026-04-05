<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Keterlambatan;
use Illuminate\Support\Facades\Auth;

class KeterlambatanController extends Controller
{
    /**
     * Halaman petugas input keterlambatan
    */
    public function index()
    {
        // 🔒 CEK LOGIN
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 🔒 CEK ROLE
        if (!in_array(Auth::user()->role, ['petugas', 'admin'])) {
            abort(403);
        }

        $riwayat = Keterlambatan::with(['siswa.kelas'])
            ->orderBy('tanggal','desc')
            ->get();

        $siswas = Siswa::with('kelas')
            ->whereHas('kelas')
            ->select('id','nama','kelas_id')
            ->get();

        return view('petugas.keterlambatan', compact('riwayat', 'siswas'));
    }

    /**
     * Simpan data keterlambatan
     */
    public function store(Request $request)
    {
        // 🔒 CEK LOGIN
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 🔒 CEK ROLE
        if (!in_array(Auth::user()->role, ['petugas', 'admin'])) {
            abort(403);
        }

        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal'  => 'required|date',
            'alasan'   => 'required|string',
        ]);

        Keterlambatan::create([
            'siswa_id'   => $request->siswa_id,
            'tanggal'    => $request->tanggal,
            'alasan'     => $request->alasan,
            'created_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Data keterlambatan berhasil disimpan');
    }

    /**
     * API cari siswa
     */
    public function cariSiswa(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $q = $request->q;

        $siswa = Siswa::with('kelas')
            ->where('nama', 'like', "%$q%")
            ->whereHas('kelas')
            ->limit(10)
            ->get();

        return response()->json($siswa);
    }
}
