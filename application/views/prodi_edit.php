<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Program Studi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4">
      <h3 class="text-center text-primary mb-4">Form Edit Program Studi</h3>

      <form action="<?= site_url('prodi/perbaharui/'.$prodi->id_prodi) ?>" method="post">
        <div class="mb-3">
          <label for="kode_prodi" class="form-label">Kode Prodi</label>
          <input type="text" class="form-control" id="kode_prodi" name="kode_prodi" value="<?= $prodi->kode_prodi; ?>" required>
        </div>
        <div class="mb-3">
          <label for="nama_prodi" class="form-label">Nama Prodi</label>
          <input type="text" class="form-control" id="nama_prodi" name="nama_prodi" value="<?= $prodi->nama_prodi; ?>" required>
        </div>
        <div class="text-center">
          <button type="submit" class="btn btn-primary">💾 Simpan</button>
          <a href="<?= site_url('prodi') ?>" class="btn btn-secondary">⬅️ Kembali</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
