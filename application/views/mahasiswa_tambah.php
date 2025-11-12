<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Mahasiswa oleh Reyan Prahara - 2310010151</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    h1 {
      color: #0d6efd;
      text-align: center;
      margin-bottom: 20px;
    }
    footer {
      text-align: center;
      margin-top: 30px;
      color: #6c757d;
    }
  </style>
</head>

<body>
  <div class="container mt-5">
    <div class="card p-4">
      <h1>Form Tambah Mahasiswa</h1>
      <form action="<?= site_url('mahasiswa/simpan') ?>" method="post">
        <div class="mb-3">
          <label for="nim" class="form-label">NIM</label>
          <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM" required>
        </div>

        <div class="mb-3">
          <label for="nama_mhs" class="form-label">Nama Mahasiswa</label>
          <input type="text" class="form-control" id="nama_mhs" name="nama_mhs" placeholder="Masukkan Nama Mahasiswa" required>
        </div>
        
        <div class="mb-3">
          <label for="id_prodi" class="form-label">Program Studi</label>
          <select name="id_prodi" id="id_prodi" class="form-control" required>
          <option value="">-- Pilih Program Studi --</option>
            <?php foreach ($prodi as $p): ?>
               <option value="<?= $p->id_prodi ?>"><?= $p->nama_prodi ?></option>
            <?php endforeach; ?>
        </select>
      </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary px-4">💾 Simpan</button>
          <a href="<?= site_url('mahasiswa') ?>" class="btn btn-secondary px-4">⬅️ Kembali</a>
        </div>
      </form>
    </div>

    <footer>
      <p>© 2025 | Reyan Prahara - 2310010151</p>
    </footer>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
