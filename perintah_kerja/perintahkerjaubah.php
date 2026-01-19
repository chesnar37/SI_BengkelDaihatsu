<?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "Select*from perintah_kerja where no_pkb = '$_GET[no_pkb]'");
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

<h3> SERVICE CHESNAR 🛻 </h3>

<form action="" method="post">
<table>
    <h4>FORM UBAH</h4>
    <tr>
        <td> no pkb  </td>
        <td> <input type="text" name="no_pkb" value="<?php echo $data['no_pkb'];?>" readonly> </td>
    </tr>
    <tr><td> 
        tipe
        <td><select name="no_rangka" style="width:170px;">
        <?php
        include '../koneksi.php';
        $ambilkendaraan=mysqli_query($conn, "SELECT * FROM kendaraan");
        while ($kendaraan = mysqli_fetch_array($ambilkendaraan)) {
            $selected = ($data['no_rangka'] == $kendaraan['no_rangka']) ? 'selected' : '';
            echo "<option value='$kendaraan[no_rangka]' $selected>$kendaraan[tipe]</option>";
        }
        ?></td>
        </select>
        </td></tr>
    </tr>

    <tr>
        <td> tanggal</td>
        <td> <input type="date" name="tanggal" value="<?php echo $data['tanggal'];?>" >  </td>
    </tr>

    <tr>
        <td> no pss</td>
        <td> <input type="text" name="no_pss" value="<?php echo $data['no_pss'];?>" >  </td>
    </tr>

    <tr>
        <td> jam</td>
        <td> <input type="text" name="jam" value="<?php echo $data['jam'];?>" >  </td>
    </tr>

    <tr>
        <td> metode pembayaran</td>
        <td> <input type="text" name="metode_pembayaran" value="<?php echo $data['metode_pembayaran'];?>" >  </td>
    </tr>

    <tr>
        <td> keluhan pelanggan</td>
        <td> <input type="text" name="keluhan_pelanggan" value="<?php echo $data['keluhan_pelanggan'];?>" >  </td>
    </tr>

    <tr>
        <td> kilometer</td>
        <td> <input type="text" name="kilometer" value="<?php echo $data['kilometer'];?>" >  </td>
    </tr>

    <tr>
        <td> stnk</td>
        <td> <input type="text" name="stnk" value="<?php echo $data['stnk'];?>" >  </td>
    </tr>

    <tr>
        <td> suku cadang</td>
        <td> <input type="text" name="suku_cadang" value="<?php echo $data['suku_cadang'];?>" >  </td>
    </tr>

    <tr>
        <td> biaya jasa</td>
        <td> <input type="text" name="biaya_jasa" value="<?php echo $data['biaya_jasa'];?>" >  </td>
    </tr>

    <tr>
        <td> total estimasi tagihan</td>
        <td> <input type="text" name="total_estimasi_tagihan" value="<?php echo $data['total_estimasi_tagihan'];?>" >  </td>
    </tr>

    <tr>
        <td> nama pembawa kendaraan</td>
        <td> <input type="text" name="nama_pembawa_kendaraan" value="<?php echo $data['nama_pembawa_kendaraan'];?>" >  </td>
    </tr>

    <tr>
        <td> telp pembawa kendaraan</td>
        <td> <input type="text" name="telp_pembawa_kendaraan" value="<?php echo $data['telp_pembawa_kendaraan'];?>" >  </td>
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
    $suku_cadang= $_POST['suku_cadang'];
    $biaya_jasa= $_POST['biaya_jasa'];
    $total_estimasi_tagihan= $_POST['total_estimasi_tagihan'];
    $nama_pembawa_kendaraan= $_POST['nama_pembawa_kendaraan'];
    $telp_pembawa_kendaraan= $_POST['telp_pembawa_kendaraan'];

    
    mysqli_query($conn, "UPDATE nota SET no_rangka='$no_rangka', no_pss='$no_pss',  tanggal=' $tanggal',  jam=' $jam', metode_pembayaran='$metode_pembayaran', keluhan_pelanggan='$keluhan_pelanggan', kilometer ='$kilometer', stnk ='$stnk', suku_cadang='$suku_cadang', biaya_jasa ='$biaya_jasa', total_estimasi_tagihan='$total_estimasi_tagihan', nama_pembawa_kendaraan='$nama_pembawa_kendaraan', telp_pembawa_kendaraan='$telp_pembawa_kendaraan' WHERE no_pkb='$$no_pkb'");
    header("location:perintah_kerjalihat.php");
}
?>