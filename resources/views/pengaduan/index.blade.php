<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pengaduan Mahasiswa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #1e3a5f;
            color: white;
            padding: 22px 8%;
        }

        header h2 {
            margin-bottom: 8px;
        }

        .container {
            width: 85%;
            margin: 35px auto;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #1e3a5f;
            margin-bottom: 10px;
        }

        .btn {
            display: inline-block;
            background: #1e3a5f;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 18px;
        }

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eaf0f6;
        }

        .status {
            color: #b7791f;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>

<body>

<header>
    <h2>Aplikasi Pengaduan Mahasiswa</h2>
    <p>Sampaikan pengaduan dan aspirasi Anda dengan mudah.</p>
</header>

<div class="container">

    <div class="welcome">
        <h2>Selamat Datang!</h2>
        <p>Silakan sampaikan pengaduan Anda melalui aplikasi ini.
        Pengaduan akan diteruskan kepada petugas untuk ditindaklanjuti.</p>

        <a href="{{ route('pengaduan.create') }}" class="btn">
            Buat Pengaduan
        </a>
    </div>

    <div class="table-box">
        <h3>Daftar Pengaduan</h3>

        @if(session('success'))
            <p style="color: green; margin-top: 15px;">
                {{ session('success') }}
            </p>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelapor</th>
                    <th>Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggapan Petugas</th>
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
                        <td>{{ $pengaduan->tanggapan ?? 'Belum ada tanggapan' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Belum ada pengaduan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<footer>
    &copy; 2026 Aplikasi Pengaduan Mahasiswa
</footer>

</body>
</html>
