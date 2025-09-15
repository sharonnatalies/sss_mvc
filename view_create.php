<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Tambah Mahasiswa</h2>
    <form method="POST" action="controller.php">
        <input type="hidden" name="action" value="create">

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <select name="id_jurusan" class="form-control" required>
                <option value="" disabled selected>-- Pilih Jurusan --</option>
                <option value="1">IMT</option>
                <option value="2">IBM-RC</option>
                <option value="3">IBM-IC</option>
                <option value="4">ISB</option>
                <option value="5">FK</option>
                <option value="6">PSY</option>
                <option value="7">CB</option>
                <option value="8">FKG</option>
                <option value="9">HTB</option>
                <option value="10">ARS</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Tambah</button>
        <a href="view_mahasiswa.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>
