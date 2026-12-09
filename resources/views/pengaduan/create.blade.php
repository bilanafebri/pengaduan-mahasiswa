
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h2 {
            color: #1e3a5f;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        button {
            background: #1e3a5f;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
        }

        .back {
            color: #1e3a5f;
            text-decoration: none;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('pengaduan.index') }}" class="back">
        ← Kembali
    </a>

    <h2>Formulir Pengaduan</h2>
    <p>Silakan isi formulir pengaduan dengan lengkap.</p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengaduan.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Judul Pengaduan</label>
        <input type="text" name="judul_pengaduan"
               value="{{ old('judul_pengaduan') }}" required>

        <label>Kategori Pengaduan</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Akademik">Akademik</option>
            <option value="Fasilitas">Fasilitas</option>
            <option value="Pelayanan">Pelayanan</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <label>Isi Pengaduan</label>
        <textarea name="isi_pengaduan" required>{{ old('isi_pengaduan') }}</textarea>

        <label>Foto Bukti (Opsional)</label>
        <input type="file" name="foto_bukti" accept=".jpg,.jpeg,.png">

        <button type="submit">Kirim Pengaduan</button>

    </form>

</div>

</body>
</html>
