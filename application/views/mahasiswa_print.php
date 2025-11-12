<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cetak Daftar Mahasiswa oleh Reyan Prahara - 2310010151</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #555;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        footer {
            text-align: center;
            margin-top: 30px;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>
<body onload="window.print()">

    <h2>Daftar Mahasiswa</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Program Studi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($mahasiswa as $mhs): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $mhs->NIM; ?></td>
                <td><?= $mhs->nama_mhs; ?></td>
                <td><?= isset($mhs->nama_prodi) ? $mhs->nama_prodi : '-'; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <footer>
        <p>© 2025 | Dicetak oleh Reyan Prahara - 2310010151</p>
    </footer>

</body>
</html>
