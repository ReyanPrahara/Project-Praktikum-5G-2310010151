<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Edit Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4">
      <h3 class="text-center text-primary mb-4">Form Edit Mahasiswa</h3>

      <form action="<?= site_url('mahasiswa/perbaharui/' . $mahasiswa->NIM) ?>" method="post">
        <div class="mb-3">
          <label for="nim" class="form-label">NIM</label>
          <input type="text" class="form-control" id="nim" name="nim" value="<?= $mahasiswa->NIM; ?>" readonly>
        </div>

        <div class="mb-3">
          <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
          <input type="text" class="form-control" id="nama_mhs" name="nama_mhs" value="<?= $mahasiswa->nama_mhs; ?>" required>
        </div>

        <div class="mb-3">
          <label for="id_prodi" class="form-label">Program Studi</label>
          <select name="id_prodi" id="id_prodi" class="form-control" required>
            <option value="">-- Pilih Program Studi --</option>
            <?php foreach ($prodi as $ps): ?>
              <option value="<?= $ps->id_prodi ?>"
                <?= ($mahasiswa->id_prodi == $ps->id_prodi) ? 'selected' : '' ?>>
                <?= $ps->nama_prodi ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary">💾 Simpan</button>
          <a href="<?= site_url('mahasiswa') ?>" class="btn btn-secondary">⬅️ Kembali</a>
        </div>
      </form>

    </div>
  </div>
</body>
</html>
