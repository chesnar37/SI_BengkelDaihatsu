<?php
ob_start();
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
<h3> SERVICE CHESNAR 🛻 </h3>

<form action="" method="post">
<table>
    <h4>FORM TAMBAH</h4>
    <tr>
        <td> no pkb </td>
        <td> <input type="text" name="no_pkb"> </td>
    </tr>
    <tr><td> 
        no_rangka
        <td><select name="no_rangka" style="width:170px;">
        <option value="">--Pilih--</option>
        <?php
        include '../koneksi.php';
        $query=mysqli_query($conn, "SELECT * FROM kendaraan");
        while ($data = mysqli_fetch_array($query)) {
        ?>
          
            <option value="<?php echo $data['no_rangka'];?>" >
            <?php echo $data['no_rangka'];?></option>
        <?php
        }
        ?></td>
        </select>
        </td></tr>

    <tr>
        <td> no pss</td>
        <td> <input type="text" name="no_pss"> </td>
    </tr>

    <tr>
        <td> tanggal</td>
        <td> <input type="date" name="tanggal"> </td>
    </tr>

    <tr>
        <td> jam </td>
        <td> <input type="text" name="jam"> </td>
    </tr>

    <tr>
        <td> metode pembayaran</td>
        <td> <input type="text" name="metode_pembayaran"> </td>
    </tr>

    <tr>
        <td> keluhan pelanggan</td>
        <td> <input type="text" name="keluhan_pelanggan"> </td>
    </tr>
    <tr>
        <td> kilometer</td>
        <td> <input type="text" name="kilometer"> </td>
    </tr>

    <tr>
        <td> stnk </td>
        <td> <input type="text" name="stnk"> </td>
    </tr>

    <tr>
        <td> buku srv </td>
        <td> <input type="text" name="buku_srv"> </td>
    </tr>

    <tr>
        <td> suku cadang </td>
        <td> <input type="text" name="suku_cadang"> </td>
    </tr>

    <tr>
        <td> biaya jasa </td>
        <td> <input type="text" name="biaya_jasa"> </td>
    </tr>

    <tr>
        <td> total estimasi tagihan </td>
        <td> <input type="text" name="total_estimasi_tagihan"> </td>
    </tr>

    <tr>
        <td> nama pembawa kendaraan </td>
        <td> <input type="text" name="nama_pembawa_kendaraan"> </td>
    </tr>

    <tr>
        <td> telp pembawa kendaraan </td>
        <td> <input type="text" name="telp_pembawa_kendaraan"> </td>
    </tr>

    <tr>
        <td><a class="kembali" href="perintahkerjalihat.php">Kembali</a></td>
        <td><input type="submit" name="proses" value="Simpan"> </td>
    </tr>



</table>

</form>
</html>

<?php

if (isset($_POST['proses'])){
    include '../koneksi.php';
  
    $no_pkb= $_POST['no_pkb'];
    $no_rangka = $_POST['no_rangka'];
    $no_pss= $_POST['no_pss'];
    $tanggal= $_POST['tanggal'];
    $jam= $_POST['jam'];
    $metode_pembayaran= $_POST['metode_pembayaran'];
    $keluhan_pelanggan= $_POST['keluhan_pelanggan'];
    $kilometer= $_POST['kilometer'];
    $stnk= $_POST['stnk'];
    $buku_srv= $_POST['buku_srv'];
    $suku_cadang= $_POST['suku_cadang'];
    $biaya_jasa= $_POST['biaya_jasa'];
    $total_estimasi_tagihan= $_POST['total_estimasi_tagihan'];
    $nama_pembawa_kendaraan= $_POST['nama_pembawa_kendaraan'];
    $telp_pembawa_kendaraan= $_POST['telp_pembawa_kendaraan'];
    

    
    mysqli_query($conn, "INSERT INTO perintah_kerja VALUES('$no_pkb','$no_rangka', '$no_pss', '$tanggal', '$jam', '$metode_pembayaran', '$keluhan_pelanggan', '$kilometer', '$stnk','$buku_srv', '$suku_cadang', '$biaya_jasa' , '$total_estimasi_tagihan', '$nama_pembawa_kendaraan', '$telp_pembawa_kendaraan' )");
    header("location:perintah_kerjalihat.php");
}
ob_end_flush();
?>