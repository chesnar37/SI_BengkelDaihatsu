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
<h3> SERVICE CHESNAR 🛻</h3>

<form action="" method="post">
<table>
    <h4>FORM TAMBAH</h4>
    <tr>
        <td> id customer </td>
        <td> <input type="text" name="id_customer"> </td>
    </tr>
    <tr>
        <td> Nama </td>
        <td> <input type="text" name="nama"> </td>
    </tr>

    <tr>
        <td> alamat</td>
        <td> <input type="text" name="alamat"> </td>
    </tr>

    <tr>
        <td> no telepon</td>
        <td> <input type="text" name="no_telepon"> </td>
    </tr>

    <tr>
        <td> kode pelanggan</td>
        <td> <input type="text" name="kode_pelanggan"> </td>
    </tr>

    <tr>
        <td> no astraworld</td>
        <td> <input type="text" name="no_astraworld"> </td>
    </tr>

    <tr>
        <td> pihak yang dapat di tlp</td>
        <td> <input type="text" name="pihak_yangdapat_dihubungi"> </td>
    </tr>

    <tr>
        <td> tlp cadangan </td>
        <td> <input type="text" name="telp_yangdapat_dihubungi"> </td>
    </tr>
    <tr>
        <td><a class="kembali" href="customerlihat.php">Kembali</a></td>
        <td><input type="submit" name="proses" value="Simpan"> </td>
    </tr>

</table>

</form>
</html>

<?php

if (isset($_POST['proses'])){
    include '../koneksi.php';
  
    $id_customer= $_POST['id_customer'];
    $nama = $_POST['nama'];
    $alamat= $_POST['alamat'];
    $no_telepon = $_POST['no_telepon'];
    $kode_pelanggan = $_POST['kode_pelanggan'];
    $no_astraworld = $_POST['no_astraworld'];
    $pihak_yangdapat_dihubungi = $_POST['pihak_yangdapat_dihubungi'];
    $telp_yangdapat_dihubungi = $_POST['telp_yangdapat_dihubungi'];
    
    mysqli_query($conn, "INSERT INTO customer VALUES('$id_customer','$nama','$alamat', '$no_telepon', '$kode_pelanggan', '$no_astraworld', '$pihak_yangdapat_dihubungi', '$telp_yangdapat_dihubungi' )");
    header("location:customerlihat.php");
}
?>
