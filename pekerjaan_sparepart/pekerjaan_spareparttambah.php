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
        margin: 20px auto;
        width: 80%;
        background-color: #006837;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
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
        padding: 5px;
        width: 100%;
        box-sizing: border-box;
        background-color: #e6f2e6;
        color: #333;
    }

    input[type="submit"] {
        padding: 8px 20px;
        background-color: #003d1f;
        color: #fff;
        border: none;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #004d25;
    }

    .edit,
    .hapus,
    .kembali {
        padding: 7.5px 10px;
        background-color: #003d1f;
        color: #fff;
        text-decoration: none;
        border-radius: 3px;
    }

    .edit:hover,
    .hapus:hover,
    .kembali:hover {
        background-color: #004d25;
    }

    .edit {
        margin-right: 5px;
    }

    .kembali {
        margin-top: 1px;
    }

    .kembali:hover {
        background-color: #e6f2e6;
        color: #003d1f;
    }

</style>
<h3>SERVICE CHESNAR 🛻 </h3>

<form action="" method="post">
<table>
    <h4>FORM TAMBAH PEKERJAAN SPAREPART</h4>
    <tr>
        <td> id pekerjaan sparepart </td>
        <td> <input type="text" name="id_pekerjaan_sparepart"> </td>
    </tr>
    <tr>
        <td> nama pekerjaan sparepart </td>
        <td> <input type="text" name="nama_pekerjaan_sparepart"> </td>
    </tr>

    <tr>
        <td> harga</td>
        <td> <input type="text" name="harga"> </td>
    </tr>

    <tr>
        <td> keterangan</td>
        <td> <input type="text" name="keterangan"> </td>
    </tr>

    <tr>
        <td><a class="kembali" href="pekerjaan_sparepartlihat.php">Kembali</a></td>
        <td><input type="submit" name="proses" value="Simpan"> </td>
    </tr>

</table>

</form>
</html>

<?php

if (isset($_POST['proses'])){
    include '../koneksi.php';
  
    $id_pekerjaan_sparepart= $_POST['id_pekerjaan_sparepart'];
    $nama_pekerjaan_sparepart = $_POST['nama_pekerjaan_sparepart'];
    $harga= $_POST['harga'];
    $keterangan = $_POST['keterangan'];
    
    mysqli_query($conn, "INSERT INTO pekerjaan_sparepart VALUES('$id_pekerjaan_sparepart','$nama_pekerjaan_sparepart','$harga', '$keterangan' )");
    header("location:pekerjaan_sparepartlihat.php");
}
?>