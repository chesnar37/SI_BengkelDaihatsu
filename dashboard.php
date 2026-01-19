<?php
session_start();
$conn = new mysqli("localhost", "root", "", "dbservicechesnar");

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query untuk menghitung jumlah pelanggan unik dari tabel transaksi
$query_pelanggan = $conn->query("SELECT COUNT(DISTINCT nama) AS total_pelanggan FROM customer");
$data_pelanggan = $query_pelanggan->fetch_assoc();
$total_pelanggan = $data_pelanggan['total_pelanggan'];

// Ambil halaman yang diminta dari parameter URL (default ke dashboard)
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>


<!DOCTYPE html>
<html lang="id">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard </title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function loadTransactions() {
            $.ajax({
                url: "get_customer.php",
                method: "GET",
                success: function(data) {
                    $("#transactions-table").html(data);
                }
            });
        }

        $(document).ready(function() {
            loadTransactions();
            setInterval(loadTransactions, 5000);
        });
    </script>

    <style>
body {
    display: flex;
    background: linear-gradient(135deg, #004225, #0b6623);
    color: white;
}

.sidebar {
    width: 260px;
    height: 100vh;
    background: #123524;
    color: white;
    padding: 20px;
    position: fixed;
    box-shadow: 4px 0 10px rgba(0, 0, 0, 0.2);
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 22px;
    font-weight: bold;
}

.menu {
    list-style: none;
    padding-top: 10px;
}

.menu li {
    margin: 10px 0;
}

.menu a {
    text-decoration: none;
    color: white;
    display: flex;
    align-items: center;
    font-size: 16px;
    padding: 12px 15px;
    border-radius: 5px;
    transition: 0.3s;
}

.menu a:hover,
.menu a.active {
    background: #0b6623;
    transform: scale(1.05);
}

.main-content {
    margin-left: 260px;
    padding: 20px;
    width: calc(100% - 260px);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255, 255, 255, 0.1);
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    background: rgba(255, 255, 255, 0.1);
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.2);
}

.table-container {
    margin-top: 30px;
    background: rgba(255, 255, 255, 0.1);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th,
td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid rgba(255, 255, 255, 0.3);
}

th {
    background: #0b6623;
    color: white;
}

tr:hover {
    background: rgba(255, 255, 255, 0.2);
}

@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
        width: 100%;
    }

    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        box-shadow: none;
    }
}



    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>🛻 Service Chesnar</h2>
        <ul class="menu">
            <li><a href="dashboard.php?page=dashboard" class="<?= ($page == 'dashboard') ? 'active' : '' ?>">🏩 Dashboard</a></li>
            <li><a href="customer/customerlihat.php">Customer</a></li>
            <li><a href="kendaraan/kendaraanlihat.php">Kendaraan</a></li> 
            <li><a href="pegawai/pegawailihat.php">Pegawai</a></li> 
            <li><a href="pekerjaan_sparepart/pekerjaan_sparepartlihat.php">Pekerjaan Sparepart</a></li> 
            <li><a href="perintah_kerja/perintahkerjalihat.php">Perintah Kerja</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h2> Dashboard Admin</h2>
        </div>

        <div class="stats">
    <div class="card">
        <h3>👥 <?php echo $total_pelanggan; ?></h3>
        <p>Total Pelanggan</p>
    </div>
</div>

        
        <div class="table-container">
            <h3>📑 Customer-Customer</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>No telepon</th>
                    </tr>
                </thead>
                <tbody id="transactions-table">
                    <!-- Data akan diperbarui secara realtime -->
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>