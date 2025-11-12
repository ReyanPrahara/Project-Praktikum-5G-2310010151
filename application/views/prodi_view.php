<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Program Studi oleh Reyan Prahara - 2310010151</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h1 class="text-center text-primary mb-4">Data Program Studi</h1>

    <div class="mb-3 text-end">
      <a href="<?= site_url('prodi/tambah') ?>" class="btn btn-success">➕ Tambah Prodi</a>
    </div>

    <table class="table table-bordered table-hover bg-white shadow-sm">
      <thead class="table-primary text-center">
        <tr>
          <th>No</th>
          <th>Kode Prodi</th>
          <th>Nama Prodi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($prodi as $row): ?>
        <tr>
          <td class="text-center"><?= $no++; ?></td>
          <td><?= $row->kode_prodi; ?></td>
          <td><?= $row->nama_prodi; ?></td>
          <td class="text-center">
            <a href="<?= site_url('prodi/edit/'.$row->id_prodi) ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
            <a href="<?= site_url('prodi/hapus/'.$row->id_prodi) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <footer class="text-center mt-4 text-muted">
      <p>© 2025 | Reyan Prahara - 2310010151</p>
    </footer>
  </div>
</body>
</html>
