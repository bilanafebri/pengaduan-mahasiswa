
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #1e3a5f;
            color: white;
            padding: 25px 8%;
        }

        .container {
            width: 90%;
            margin: 35px auto;
        }

        .ringkasan {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .kartu {
            background: white;
            padding: 22px;
            border-radius: 10px;
            border-left: 5px solid #1e3a5f;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .kartu h3 {
            margin: 0 0 12px;
            font-size: 15px;
            color: #666;
        }

        .kartu p {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 650px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eaf0f6;
        }

        button {
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-tambah {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-edit {
            background: #0d6efd;
        }

        .btn-hapus {
            background: #dc3545;
        }

        .btn-detail {
            display: inline-block;
            background: #0d6efd;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-logout {
            background: #dc3545;
        }

        .pesan {
            padding: 12px;
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .error {
            padding: 12px;
            background: #f8d7da;
            color: #842029;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .aksi {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .aksi form {
            margin: 0;
        }

        .status {
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>
    <h2>Dashboard Admin</h2>
    <p>Pengelolaan Aplikasi Pengaduan Mahasiswa</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
</header>

<div class="container">

    @if(session('success'))
        <div class="pesan">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <!-- Ringkasan Data -->
    <div class="ringkasan">

        <div class="kartu">
            <h3>Total Pengguna</h3>
            <p>{{ $totalPengguna }}</p>
        </div>

        <div class="kartu">
            <h3>Total Pengaduan</h3>
            <p>{{ $totalPengaduan }}</p>
        </div>

        <div class="kartu">
            <h3>Pengaduan Menunggu</h3>
            <p>{{ $menunggu }}</p>
        </div>

        <div class="kartu">
            <h3>Pengaduan Diproses</h3>
            <p>{{ $diproses }}</p>
        </div>

        <div class="kartu">
            <h3>Pengaduan Selesai</h3>
            <p>{{ $selesai }}</p>
        </div>

    </div>

    <!-- Data Pengaduan -->
    <div class="box">

        <h2>Data Pengaduan Mahasiswa</h2>
        <p>Daftar seluruh pengaduan yang masuk ke dalam aplikasi.</p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelapor</th>
                    <th>Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengaduans as $pengaduan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pengaduan->nama_pelapor }}</td>
                        <td>{{ $pengaduan->judul_pengaduan }}</td>
                        <td>{{ $pengaduan->kategori }}</td>
                        <td class="status">{{ $pengaduan->status }}</td>
                        <td>
                            <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}"
                               class="btn-detail">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada pengaduan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <!-- Data Pengguna -->
    <div class="box">

        <h2>Data Pengguna</h2>

        <a href="{{ route('admin.pengguna.create') }}" class="btn-tambah">
            + Tambah Pengguna
        </a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>

                        <td>
                            <div class="aksi">

                                <a href="{{ route('admin.pengguna.edit', $user->id) }}">
                                    <button type="button" class="btn-edit">
                                        Edit
                                    </button>
                                </a>

                                @if($user->id != auth()->id())
                                    <form action="{{ route('admin.pengguna.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span>Akun Anda</span>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
