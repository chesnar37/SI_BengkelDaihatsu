<?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "SELECT * FROM customer WHERE id_customer = '$_GET[id_customer]'");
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
        <td> id customer </td>
        <td> <input type="text" name="id_customer" value="<?php echo $data['id_customer'];?>" readonly> </td>
    </tr>

    <tr>
        <td> Nama </td>
        <td> <input type="text" name="nama" value="<?php echo $data['nama'];?>"> </td>
    </tr>

    <tr>
        <td> alamat</td>
        <td> <input type="text" name="alamat" value="<?php echo $data['alamat'];?>"> </td>
    </tr>
    
    <tr>
        <td> no telepon</td>
        <td> <input type="text" name="no_telepon" value="<?php echo $data['no_telepon'];?>"> </td>
    </tr>

    <tr>
        <td> kode pelanggan</td>
        <td> <input type="text" name="kode_pelanggan" value="<?php echo $data['kode_pelanggan'];?>"> </td>
    </tr>

    <tr>
        <td> pihak yang dapat di tlp</td>
        <td> <input type="text" name="pihak_yangdapat_dihubungi" value="<?php echo $data['pihak_yangdapat_dihubungi'];?>"> </td>
    </tr>

    <tr>
        <td> tlp cadangan</td>
        <td> <input type="text" name="telp_yangdapat_dihubungi" value="<?php echo $data['telp_yangdapat_dihubungi'];?>"> </td>
    </tr>

    <tr>
        <td><input type="submit" name="proses" value="Ubah customer">|<a class="kembali" href="customerlihat.php">kembali</a> </td>
    </tr>
</form>
</table>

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

    mysqli_query($conn, "UPDATE customer SET nama='$nama', alamat='$alamat', no_telepon ='$no_telepon', kode_pelanggan = '$kode_pelanggan', no_astraworld= '$no_astraworld', pihak_yangdapat_dihubungi = '$pihak_yangdapat_dihubungi', telp_yangdapat_dihubungi = ' $telp_yangdapat_dihubungi'  WHERE id_customer='$id_customer'");
    header("location:customerlihat.php");
}
?>