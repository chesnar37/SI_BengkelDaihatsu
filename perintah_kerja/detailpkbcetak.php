<?php
include '../koneksi.php';

if (!isset($_GET['no_pkb'])) {
    echo "No PKB tidak ditemukan.";
    exit;
}

$no_pkb = $_GET['no_pkb'];

// Detail pekerjaan dan sparepart
$query = mysqli_query($conn, " 
    SELECT d.no_pkb, d.total, p.nama_pekerjaan_sparepart, p.harga, p.keterangan
    FROM detail_pkb d
    JOIN pekerjaan_sparepart p ON d.id_pekerjaan_sparepart = p.id_pekerjaan_sparepart
    WHERE d.no_pkb = '$no_pkb'
");

$items = [];
while ($row = mysqli_fetch_assoc($query)) {
    $items[] = $row;
}

// Info pegawai, customer, tanggal dan jam
$queryInfo = mysqli_query($conn, "
    SELECT 
        pg.Nama_pegawai, 
        c.nama AS nama_customer, 
        pk.tanggal, 
        pk.jam 
    FROM perintah_kerja pk
    JOIN pegawai pg ON pk.no_pkb = pg.no_pkb
    JOIN kendaraan k ON pk.no_rangka = k.no_rangka
    JOIN customer c ON k.id_customer = c.id_customer
    WHERE pk.no_pkb = '$no_pkb'
");

$info = mysqli_fetch_assoc($queryInfo);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice PKB</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #000;
            margin: 40px;
            background-color: #fff;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header img {
            height: 80px;
        }

        .header .bengkel-info {
            text-align: right;
        }

        .header .bengkel-info h2 {
            margin: 0;
            font-size: 22px;
        }

        .header .bengkel-info p {
            margin: 2px 0;
            font-size: 14px;
        }

        .invoice-title {
            text-align: center;
            margin: 30px 0 10px;
            font-size: 20px;
            font-weight: bold;
        }

        .info-table, .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .info-table th,
        .info-table td,
        .detail-table th,
        .detail-table td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        .info-table th {
            width: 200px;
            background-color: #f0f0f0;
            text-align: left;
        }

        .detail-table th {
            background-color: #e0e0e0;
        }

        .signature {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
        }

        .signature div {
            width: 200px;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none;
            }
        }

        .print-button {
            margin-top: 30px;
            text-align: center;
        }

        .print-button button {
            padding: 10px 25px;
            font-size: 16px;
            background-color: #004225;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-button button:hover {
            background-color: #006400;
        }
    </style>
</head>
<body>

<div class="header">
    
    <div class="bengkel-info">
        <h2>Bengkel Service CHESNAR</h2>
        <p>Jl. Contoh Alamat No. 123, Jakarta</p>
        <p>Telp: (021) 12345678 | Email: qaharualsisc@gmail.com</p>
    </div>
</div>

<div class="invoice-title">INVOICE DETAIL PKB</div>

<?php if ($info): ?>
<table class="info-table">
    <tr>
        <th>No PKB</th>
        <td><?= htmlspecialchars($no_pkb) ?></td>
    </tr>
    <tr>
        <th>Nama Pegawai</th>
        <td><?= htmlspecialchars($info['Nama_pegawai']) ?></td>
    </tr>
    <tr>
        <th>Nama Customer</th>
        <td><?= htmlspecialchars($info['nama_customer']) ?></td>
    </tr>
    <tr>
        <th>Tanggal</th>
        <td><?= htmlspecialchars($info['tanggal']) ?></td>
    </tr>
    <tr>
        <th>Jam</th>
        <td><?= htmlspecialchars($info['jam']) ?></td>
    </tr>
</table>
<?php endif; ?>

<table class="detail-table">
    <tr>
        <th>Nama Pekerjaan / Sparepart</th>
        <th>Harga</th>
        <th>Total</th>
        <th>Keterangan</th>
    </tr>
    <?php if (count($items) > 0): ?>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['nama_pekerjaan_sparepart']) ?></td>
                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($item['total'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($item['keterangan']) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="4" align="center">Tidak ada detail PKB ditemukan.</td></tr>
    <?php endif; ?>
</table>

<div class="signature">
    <div>
        <p>Customer</p>
        <br><br><br>
        <p>______________________</p>
    </div>
    <div>
        <p>Pegawai</p>
        <br><br><br>
        <p>______________________</p>
    </div>
</div>

<div class="print-button no-print">
    <button onclick="window.print()">Cetak / Print</button>
</div>

</body>
</html>
