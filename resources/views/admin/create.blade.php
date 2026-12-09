
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
</head>
<body>

    <h2>Tambah Pengguna</h2>

    <form action="{{ route('admin.pengguna.store') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label><br>
        <input type="text" name="name" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Role</label><br>
        <select name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
            <option value="mahasiswa">Mahasiswa</option>
        </select>
        <br><br>

        <button type="submit">Simpan Pengguna</button>
    </form>

    <br>
    <a href="{{ route('admin.index') }}">Kembali</a>

</body>
</html>
