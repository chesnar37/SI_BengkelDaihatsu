<html>
<style>
    body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #004225, #006400);
    color: white;
    text-align: center;
    margin: 0;
    padding: 0;
}

h3 {
    color: white;
    text-align: center;
    margin-top: 20px;
}

form {
    margin: 20px auto;
    width: 80%;
    background: rgba(255, 255, 255, 0.1);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(255, 255, 255, 0.2);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

table td {
    padding: 10px;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

table th {
    padding: 12px;
    background: #004225;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

table tr:nth-child(even) {
    background: rgba(255, 255, 255, 0.1);
}

input[type="text"], input[type="submit"] {
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    border: none;
    border-radius: 5px;
    margin-top: 5px;
}

input[type="submit"] {
    background: #004225;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

input[type="submit"]:hover {
    background: #006400;
}

.edit, .hapus, .kembali, .back {
    padding: 8px 15px;
    background: #004225;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
    margin-top: 10px;
}

.edit:hover, .hapus:hover, .kembali:hover, .back:hover {
    background: #006400;
}

.pagination {
    margin-top: 20px;
    text-align: center;
}

.pagination a {
    display: inline-block;
    padding: 8px 12px;
    background: #004225;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin: 5px;
}

.pagination a.current {
    background: #006400;
}

.action-buttons {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}
</style>

<h3> SERVICE CHESNAR 🛻 </h3>
<form>

<h4>TABEL KENDARAAN</h4>

<div class="action-buttons">
    <a class="kembali" href="../dashboard.php">Kembali</a>
    <a class="kembali" href="kendaraantambah.php">Tambah Kendaraan</a>
</div>

<!-- <a class="kembali" href="../menu.php">Kembali</a> -->
<table border="1" align="center" width="100%">
    <tr bgcolor="green">
        <th>no rangka</th>
        <th>customer</th>
        <th>no mesin</th>
        <th>tipe</th>
        <th>warna</th>
        <th>tahun</th>
        <th>tgl bstkb</th>
        <th>Aksi</th>
    </tr>
    <tr>
        <?php
            include '../koneksi.php';
            $limit = 10; // Jumlah baris per halaman
            $page = isset($_GET['page']) ? $_GET['page'] : 1;
            $start = ($page - 1) * $limit;
        
            $query = mysqli_query($conn, "SELECT *, customer.nama FROM kendaraan join customer on kendaraan.id_customer = customer.id_customer LIMIT $start, $limit");
            while ($data=mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $data['no_rangka'] ;?></td>
                    <td><?php echo $data['nama'] ;?></td>
                    <td><?php echo $data['no_mesin'] ;?></td>
                    <td><?php echo $data['tipe'] ;?></td>
                    <td><?php echo $data['warna'] ;?></td>
                    <td><?php echo $data['tahun'] ;?></td>
                    <td><?php echo $data['tgl_bstkb'] ;?></td>
                    <td>
                    <a class="edit" href="kendaraanubah.php?no_rangka=<?php echo $data['no_rangka'];?>" >Edit</a> |
                    <a class="hapus" href="kendaraanhapus.php?no_rangka=<?php echo $data['no_rangka']; ?>" onclick="return confirm('yakin hapus?')">Hapus</a>				
                    </td>
                </tr>
                </tr>
        <?php } ?>

</table>

        <div class="pagination">
            <?php
            $query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM kendaraan");
            $data_total = mysqli_fetch_assoc($query_total);
            $total_pages = ceil($data_total['total'] / $limit);

            if ($page > 1) {
                echo '<a href="?page=' . ($page - 1) . '">Back</a>';
            }

            for ($i = 1; $i <= $total_pages; $i++) {
                if ($i == $page) {
                    echo '<a href="?page=' . $i . '" class="current">' . $i . '</a>';
                } else {
                    echo '<a href="?page=' . $i . '">' . $i . '</a>';
                }
            }

            if ($page < $total_pages) {
                echo '<a href="?page=' . ($page + 1) . '">Next</a>';
            }
            ?>
        </div>
</form>
</html>
