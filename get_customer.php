<?php
$conn = new mysqli("localhost", "root", "", "dbservicechesnar");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT id_customer, nama, no_telepon FROM customer ORDER BY id_customer  DESC";
$result = $conn->query($sql);

$no = 1;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['no_telepon']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>Tidak ada transaksi</td></tr>";
}

$conn->close();
?>