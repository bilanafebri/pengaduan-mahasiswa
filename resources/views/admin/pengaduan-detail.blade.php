
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan</title>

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
            max-width: 850px;
            margin: 35px auto;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        .data {
            margin-bottom: 20px;
        }

        .data strong {
            display: block;
            margin-bottom: 8px;
            color: #1e3a5f;
        }

        .isi {
            background: #f4f6f9;
            padding: 15px;
            border-radius: 6px;
            line-height: 1.6;
            white-space: pre-wrap;
        }

        .foto {
            max-width: 100%;
            width: 350px;
            border-radius: 8px;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            background: #eaf0f6;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn-kembali {
            display: inline-block;
            background: #1e3a5f;
            color: white;
            padding: 10px 18px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<header>
    <h2>Detail Pengaduan</h2>
    <p>Informasi lengkap pengaduan mahasiswa</p>
</header>

<div class="container">
    <div class="box">

        <div class="data">
            <strong>Nama Pelapor</strong>
            <div class="isi">{{ $pengaduan->nama_pelapor }}</div>
        </div>

        <div class="data">
            <strong>Judul Pengaduan</strong>
            <div class="isi">{{ $pengaduan->judul_pengaduan }}</div>
        </div>

        <div class="data">
            <strong>Kategori</strong>
            <div class="isi">{{ $pengaduan->kategori }}</div>
        </div>

        <div class="data">
            <strong>Isi Pengaduan</strong>
            <div class="isi">{{ $pengaduan->isi_pengaduan }}</div>
        </div>

        <div class="data">
            <strong>Foto Bukti</strong>

            @if($pengaduan->foto_bukti)
                <img
                    src="{{ asset('storage/' . $pengaduan->foto_bukti) }}"
                    class="foto"
                    alt="Foto Bukti Pengaduan">
            @else
                <div class="isi">Tidak ada foto bukti.</div>
            @endif
        </div>

        <div class="data">
            <strong>Status Pengaduan</strong>
            <span class="status">{{ $pengaduan->status }}</span>
        </div>

        <div class="data">
            <strong>Tanggapan Petugas</strong>
            <div class="isi">
                {{ $pengaduan->tanggapan ?? 'Belum ada tanggapan.' }}
            </div>
        </div>

        <a href="{{ route('admin.index') }}" class="btn-kembali">
            Kembali ke Dashboard
        </a>

    </div>
</div>

</body>
</html>
