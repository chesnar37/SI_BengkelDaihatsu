<?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "Select*from pekerjaan_sparepart where id_pekerjaan_sparepart = '$_GET[id_pekerjaan_sparepart]'");
    $data = mysqli_fetch_array($query);
            
?>
  
  <html>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #004225;
        color: #fff;
    }

    h3 {
        color: #fff;
        text-align: center;
        margin-top: 20px;
    }

    form {
        background-color: #006837;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        margin: 20px auto;
        width: 80%;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    table td, table th {
        padding: 10px;
        border: 1px solid #ccc;
    }

    table th {
        background-color: #003d1f;
        color: #fff;
    }

    table tr:nth-child(even) {
        background-color: #005a2b;
    }

    input[type="text"] {
        width: 100%;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-size: 14px;
        background-color: #e6f2e6;
        color: #333;
    }

    input[type="submit"] {
        padding: 8px 15px;
        background-color: #003d1f;
        color: #fff;
        border: none;
        border-radius: 3px;
        cursor: pointer;
        font-size: 14px;
    }

    input[type="submit"]:hover {
        background-color: #004d25;
    }

    .kembali {
        padding: 10px 10px;
        background-color: #003d1f;
        color: #fff;
        text-decoration: none;
        border-radius: 3px;
        font-size: 14px;
    }

    .kembali:hover {
        background-color: #e6f2e6;
        color: #003d1f;
    }
    
</style>
<form action="" method="post">
<table>
    <h4>FORM UBAH CUSTOMER</h4>
    <tr>
        <td> id pekerjaan sparepart </td>
        <td> <input type="text" name="id_pekerjaan_sparepart" value="<?php echo $data['id_pekerjaan_sparepart'];?>" readonly> </td>
    </tr>

    <tr>
        <td> nama pekerjaan sparepart </td>
        <td> <input type="text" name="nama_pekerjaan_sparepart" value="<?php echo $data['nama_pekerjaan_sparepart'];?>"> </td>
    </tr>

    <tr>
        <td> harga</td>
        <td> <input type="text" name="harga" value="<?php echo $data['harga'];?>"> </td>
    </tr>
    
    <tr>
        <td> keterangan</td>
        <td> <input type="text" name="keterangan" value="<?php echo $data['keterangan'];?>"> </td>
    </tr>

    <tr>
        <td><input type="submit" name="proses" value="Ubah pekerjaan sparepart">|<a class="kembali" href="pekerjaan_sparepartlihat.php">kembali</a> </td>
    </tr>
</form>
</table>

</html>

<?php

if (isset($_POST['proses'])){
    include '../koneksi.php';
    $id_pekerjaan_sparepart = $_POST['id_pekerjaan_sparepart'];
    $nama_pekerjaan_sparepart = $_POST['nama_pekerjaan_sparepart'];
    $harga = $_POST['harga'];
    $keterangan = $_POST['keterangan'];

    mysqli_query($conn, "UPDATE pekerjaan_sparepart SET nama_pekerjaan_sparepart='$nama_pekerjaan_sparepart', harga='$harga', keterangan ='$keterangan' WHERE id_pekerjaan_sparepart='$id_pekerjaan_sparepart'");
    header("location:pekerjaan_sparepartlihat.php");
}
?>