<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_pkb = $_POST['no_pkb'];
    $id_pekerjaan = $_POST['id_pekerjaan'];
    $total = $_POST['total'];

    $insert = mysqli_query($conn, "INSERT INTO detail_pkb (no_pkb, id_pekerjaan_sparepart, total) VALUES ('$no_pkb', '$id_pekerjaan', '$total')");

    if ($insert) {
        header("Location: detailpkb-lihat.php");
        exit;
    } else {
        echo "Gagal menambah data.";
    }
}

// Ambil data untuk dropdown
$pkb = mysqli_query($conn, "SELECT no_pkb FROM perintah_kerja");
$pekerjaan = mysqli_query($conn, "SELECT id_pekerjaan_sparepart, nama_pekerjaan_sparepart FROM pekerjaan_sparepart");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Detail PKB</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #004225, #006400);
            color: white;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(255, 255, 255, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input[type="number"], select {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            margin-top: 5px;
        }

        input[type="submit"] {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #004225;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #006400;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            padding: 8px 15px;
            background: #004225;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }

        .back a:hover {
            background: #006400;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Detail PKB</h2>
    <form method="post">
        <label for="no_pkb">No PKB:</label>
        <select name="no_pkb" id="no_pkb" required>
            <?php while($p = mysqli_fetch_assoc($pkb)) : ?>
                <option value="<?= $p['no_pkb'] ?>"><?= $p['no_pkb'] ?></option>
            <?php endwhile; ?>
        </select>

        <label for="id_pekerjaan">Pekerjaan / Sparepart:</label>
        <select name="id_pekerjaan" id="id_pekerjaan" required>
            <?php while($p = mysqli_fetch_assoc($pekerjaan)) : ?>
                <option value="<?= $p['id_pekerjaan_sparepart'] ?>"><?= $p['nama_pekerjaan_sparepart'] ?></option>
            <?php endwhile; ?>
        </select>

        <label for="total">Total:</label>
        <input type="number" name="total" id="total" required>

        <input type="submit" value="Simpan">
    </form>
    <div class="back">
        <a href="detailpkb-lihat.php">← Kembali</a>
    </div>
</div>
</body>
</html>
