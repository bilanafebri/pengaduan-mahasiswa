<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::query();

        // Pencarian berdasarkan nama pelapor atau judul
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_pelapor', 'like', '%' . $cari . '%')
                  ->orWhere('judul_pengaduan', 'like', '%' . $cari . '%');
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengaduans = $query->latest()->get();

        return view('petugas.index', compact('pengaduans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
            'tanggapan' => 'nullable|string',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->update([
            'status' => $request->status,
            'tanggapan' => $request->tanggapan,
        ]);

        return redirect()->route('petugas.index')
            ->with('success', 'Pengaduan berhasil diperbarui!');
    }
}
