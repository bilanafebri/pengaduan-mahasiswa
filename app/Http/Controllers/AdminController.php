<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard Admin
    public function index()
    {
        $users = User::latest()->get();
        $pengaduans = Pengaduan::latest()->get();

        $totalPengguna = User::count();
        $totalPengaduan = Pengaduan::count();
        $menunggu = Pengaduan::where('status', 'Menunggu')->count();
        $diproses = Pengaduan::where('status', 'Diproses')->count();
        $selesai = Pengaduan::where('status', 'Selesai')->count();

        return view('admin.index', compact(
            'users',
            'pengaduans',
            'totalPengguna',
            'totalPengaduan',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    // Detail Pengaduan
    public function showPengaduan($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        return view('admin.pengaduan-detail', compact('pengaduan'));
    }

    // Form Tambah Pengguna
    public function create()
    {
        return view('admin.create');
    }

    // Simpan Pengguna
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,petugas,mahasiswa',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Pengguna berhasil ditambahkan!');
    }

    // Form Edit Pengguna
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.edit', compact('user'));
    }

    // Update Pengguna
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'required|in:admin,petugas,mahasiswa',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.index')
            ->with('success', 'Data pengguna berhasil diperbarui!');
    }

    // Hapus Pengguna
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == auth()->id()) {
            return redirect()->route('admin.index')
                ->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Pengguna berhasil dihapus!');
    }
}
