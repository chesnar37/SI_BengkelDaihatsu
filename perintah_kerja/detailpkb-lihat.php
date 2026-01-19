<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Detail PKB</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #004225, #006400);
            color: white;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(255, 255, 255, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        table th, table td {
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: left;
        }

        table th {
            background: #004225;
        }

        a {
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            background: #004225;
            border-radius: 5px;
            margin-right: 5px;
            display: inline-block;
        }

        a:hover {
            background: #006400;
        }

        .add-button {
            text-align: right;
            margin-bottom: 15px;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Detail PKB</h2>
    <div class="add-button">
        <a href="detailpkb-tambah.php">+ Tambah Data</a>
    </div>
    <table>
        <tr>
            <th>No PKB</th>
            <th>ID Pekerjaan</th>
            <th>Nama Pekerjaan</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
        <?php
        $query = mysqli_query($conn, "
            SELECT d.no_pkb, d.id_pekerjaan_sparepart, p.nama_pekerjaan_sparepart, d.total 
            FROM detail_pkb d
            JOIN pekerjaan_sparepart p ON d.id_pekerjaan_sparepart = p.id_pekerjaan_sparepart
        ");
        while($row = mysqli_fetch_assoc($query)) :
        ?>
        <tr>
            <td><?= $row['no_pkb'] ?></td>
            <td><?= $row['id_pekerjaan_sparepart'] ?></td>
            <td><?= $row['nama_pekerjaan_sparepart'] ?></td>
            <td><?= $row['total'] ?></td>
            <td>
                <a href="detailpkb-ubah.php?no_pkb=<?= $row['no_pkb'] ?>&id=<?= $row['id_pekerjaan_sparepart'] ?>">Ubah</a>
                <a href="detailpkb-hapus.php?no_pkb=<?= $row['no_pkb'] ?>&id=<?= $row['id_pekerjaan_sparepart'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <div class="back">
        <a href="./perintahkerjalihat.php">← Kembali </a>
    </div>
</div>
</body>
</html>
