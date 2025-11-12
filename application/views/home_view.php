<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Utama - Reyan Prahara</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #007bff, #00c6ff);
      color: white;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .card {
      background: white;
      color: #333;
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      width: 90%;
      max-width: 500px;
      text-align: center;
    }
    h1 {
      margin-bottom: 30px;
      color: #007bff;
    }
    .btn {
      width: 100%;
      font-size: 18px;
      margin: 10px 0;
      border-radius: 10px;
      transition: all 0.3s;
    }
    .btn:hover {
      transform: scale(1.05);
    }
    footer {
      margin-top: 20px;
      font-size: 14px;
      color: #555;
    }
  </style>
</head>

<body>
  <div class="card">
    <h1>Selamat Datang 👋</h1>
    <p>Pilih halaman yang ingin Anda buka:</p>

    <a href="<?= site_url('mahasiswa') ?>" class="btn btn-primary">📘 Data Mahasiswa</a>
    <a href="<?= site_url('prodi') ?>" class="btn btn-success">🏫 Data Program Studi</a>

    <footer>
      <p>© 2025 | Reyan Prahara - 2310010151</p>
    </footer>
  </div>
</body>
</html>
