<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mahasiswa oleh Reyan Prahara - 2310010151</title>
  <!-- Tambahkan Bootstrap CSS -->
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
    <h1>Selamat Datang di Web Reyan Prahara Metode result</h1>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>NO</th>
            <th>NIM</th>
            <th>Nama</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          foreach ($result as $row) {
          ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= $row->NIM; ?></td>
              <td><?= $row->nama_mhs; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <footer>
      <p>© 2025 | Reyan Prahara - 2310010151</p>
    </footer>
  </div>

  <!-- Bootstrap JS (opsional, untuk fitur interaktif seperti modal, dropdown, dll) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
