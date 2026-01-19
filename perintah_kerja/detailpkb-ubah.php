<?php
include '../koneksi.php';

$no_pkb = $_GET['no_pkb'];
$id = $_GET['id'];

// Ambil data yang mau diubah
$query = mysqli_query($conn, "SELECT * FROM detail_pkb WHERE no_pkb = '$no_pkb' AND id_pekerjaan_sparepart = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}

// Proses simpan perubahan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $total = $_POST['total'];

    $update = mysqli_query($conn, "
        UPDATE detail_pkb 
        SET total = '$total' 
        WHERE no_pkb = '$no_pkb' AND id_pekerjaan_sparepart = '$id'
    ");

    if ($update) {
        header("Location: detailpkb-lihat.php");
        exit;
    } else {
        echo "Gagal mengubah data.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Detail PKB</title>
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

        input[type="number"], input[type="text"] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            margin-top: 5px;
        }

        input[readonly] {
            background-color: #e0e0e0;
            color: #333;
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
    <h2>Ubah Detail PKB</h2>
    <form method="post">
        <label>No PKB:</label>
        <input type="text" name="no_pkb" value="<?= $data['no_pkb'] ?>" readonly>

        <label>ID Pekerjaan:</label>
        <input type="text" name="id_pekerjaan_sparepart" value="<?= $data['id_pekerjaan_sparepart'] ?>" readonly>

        <label>Total:</label>
        <input type="number" name="total" value="<?= $data['total'] ?>" required>

        <input type="submit" value="Simpan Perubahan">
    </form>
    <div class="back">
        <a href="detailpkb-lihat.php">← Kembali</a>
    </div>
</div>
</body>
</html>
