<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mahasiswa oleh Reyan Prahara - 2310010151</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
      margin-top: 50px;
    }

    h1 {
      text-align: center;
      color: #0d6efd;
      margin-bottom: 30px;
    }

    table {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    th {
      background-color: #0d6efd !important;
      color: white;
      text-align: center;
    }

    td {
      text-align: center;
      vertical-align: middle;
    }

    footer {
      text-align: center;
      margin-top: 40px;
      color: #6c757d;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Data Mahasiswa</h1>

    <div class="mb-3 text-end">
      <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-success">➕ Tambah Mahasiswa</a>
      <a href="<?= site_url('mahasiswa/cetak') ?>" target="_blank" class="btn btn-secondary">🖨️ Cetak</a>
      </a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
            <th>Program Studi</th> <!-- ✅ Tambahan kolom baru -->
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          foreach ($mahasiswa as $row) {
          ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= isset($row->NIM) ? $row->NIM : ''; ?></td>
              <td><?= isset($row->nama_mhs) ? $row->nama_mhs : ''; ?></td>
              <td><?= isset($row->nama_prodi) ? $row->nama_prodi : '<em class="text-muted">Belum dipilih</em>'; ?></td> <!-- ✅ Tampilkan nama prodi -->
              <td>
                <a href="<?= site_url('mahasiswa/edit/' . $row->NIM) ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                <a href="<?= site_url('mahasiswa/hapus/' . $row->NIM) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus mahasiswa ini?')">🗑️ Hapus</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <footer>
      <p>© 2025 | Reyan Prahara - 2310010151</p>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
