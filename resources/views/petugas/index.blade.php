
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Petugas</title>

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
            min-width: 1100px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eaf0f6;
        }

        input, textarea, select {
            width: 100%;
            padding: 9px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            min-height: 75px;
            resize: vertical;
        }

        button {
            background: #1e3a5f;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 8px;
        }

        .btn-cari {
            background: #198754;
        }

        .btn-reset {
            background: #6c757d;
            text-decoration: none;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 8px;
        }

        .success {
            padding: 12px;
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .error {
            color: red;
        }

        .back {
            color: #1e3a5f;
            text-decoration: none;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto auto;
            gap: 10px;
            align-items: end;
            margin-top: 20px;
        }

        .filter-form label {
            display: block;
            font-weight: bold;
        }

        .status {
            font-weight: bold;
        }

        @media (max-width: 700px) {
            .filter-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Halaman Petugas</h2>
    <p>Pengelolaan Pengaduan Mahasiswa</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" style="background: #dc3545;">
            Logout
        </button>
    </form>
</header>

<div class="container">

    <div class="box">

        <a href="{{ route('pengaduan.index') }}" class="back">
            ← Kembali ke Halaman Utama
        </a>

        <h2>Daftar Pengaduan Masuk</h2>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <ul class="error">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <!-- Form Pencarian dan Filter -->
        <form action="{{ route('petugas.index') }}" method="GET" class="filter-form">

            <div>
                <label>Cari Pengaduan</label>
                <input type="text"
                       name="cari"
                       placeholder="Cari nama pelapor atau judul..."
                       value="{{ request('cari') }}">
            </div>

            <div>
                <label>Filter Status</label>
                <select name="status">
                    <option value="">Semua Status</option>

                    <option value="Menunggu"
                        {{ request('status') == 'Menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="Diproses"
                        {{ request('status') == 'Diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="Selesai"
                        {{ request('status') == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
            </div>

            <div>
                <button type="submit" class="btn-cari">
                    Cari
                </button>
            </div>

            <div>
                <a href="{{ route('petugas.index') }}" class="btn-reset">
                    Reset
                </a>
            </div>

        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelapor</th>
                    <th>Judul</th>
                    <th>Isi Pengaduan</th>
                    <th>Foto Bukti</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggapan Petugas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengaduans as $pengaduan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $pengaduan->nama_pelapor }}</td>

                        <td>{{ $pengaduan->judul_pengaduan }}</td>

                        <td>{{ $pengaduan->isi_pengaduan }}</td>

                        <td>
                            @if($pengaduan->foto_bukti)
                                <img src="{{ asset('storage/' . $pengaduan->foto_bukti) }}"
                                     width="100"
                                     alt="Foto Bukti">
                            @else
                                Tidak ada foto
                            @endif
                        </td>

                        <td>{{ $pengaduan->kategori }}</td>

                        <td class="status">
                            {{ $pengaduan->status }}
                        </td>

                        <td>
                            <form action="{{ route('petugas.update', $pengaduan->id) }}"
                                  method="POST">
                                @csrf
                                @method('PUT')

                                <select name="status" required>
                                    <option value="Menunggu"
                                        {{ $pengaduan->status == 'Menunggu' ? 'selected' : '' }}>
                                        Menunggu
                                    </option>

                                    <option value="Diproses"
                                        {{ $pengaduan->status == 'Diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="Selesai"
                                        {{ $pengaduan->status == 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>

                                <textarea name="tanggapan"
                                          placeholder="Tulis tanggapan petugas">{{ $pengaduan->tanggapan }}</textarea>

                                <button type="submit">
                                    Simpan Perubahan
                                </button>
                            </form>
                        </td>

                        <td>
                            Perbarui status dan tanggapan melalui formulir.
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Tidak ada pengaduan yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
