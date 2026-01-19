<?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "SELECT * FROM kendaraan WHERE no_rangka = '$_GET[no_rangka]'");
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
    <h4>FORM UBAH KENDARAAN</h4>
    
    <tr>
        <td> no rangka </td>
        <td> <input type="text" name="no_rangka" value="<?php echo $data['no_rangka'];?>" readonly ></td>
    </tr>

    <tr><td> 
        id_customer
        <td><select name="id_customer" style="width:170px;">
        <?php
        include '../koneksi.php';
        $ambilcustomer=mysqli_query($conn, "SELECT * FROM customer");
        while ($customer = mysqli_fetch_array($ambilcustomer)) {
            $selected = ($data['id_customer'] == $customer['id_customer']) ? 'selected' : '';
            echo "<option value='$customer[id_customer]' $selected>$customer[nama]</option>";
        }
        ?></td>
        </select>
        </td></tr>

   

    <tr>
        <td> no_mesin</td>
        <td> <input type="text" name="no_mesin" value="<?php echo $data['no_mesin'];?>"> </td>
    </tr>
    
    <tr>
        <td> tipe</td>
        <td> <input type="text" name="tipe" value="<?php echo $data['tipe'];?>"> </td>
    </tr>

    <tr>
        <td> warna</td>
        <td> <input type="text" name="warna" value="<?php echo $data['warna'];?>"> </td>
    </tr>

    <tr>
        <td> tahun</td>
        <td> <input type="text" name="tahun" value="<?php echo $data['tahun'];?>"> </td>
    </tr>

    <tr>
        <td> tgl bstkb</td>
        <td> <input type="text" name="tgl_bstkb" value="<?php echo $data['tgl_bstkb'];?>"> </td>
    </tr>

    <tr>
        <td><input type="submit" name="proses" value="Ubah kendaraan">|<a class="kembali" href="kendaraanlihat.php">kembali</a> </td>
    </tr>
</form>
</table>

</html>

<?php

if (isset($_POST['proses'])){
    include '../koneksi.php';
    $no_rangka = $_POST['no_rangka'];
    $id_customer= $_POST['id_customer'];
    $no_mesin= $_POST['no_mesin'];
    $tipe = $_POST['tipe'];
    $warna = $_POST['warna'];
    $tahun = $_POST['tahun'];
    $tgl_bstkb = $_POST['tgl_bstkb'];
    
    
    mysqli_query($conn, "UPDATE kendaraan SET id_customer='$id_customer', no_mesin='$no_mesin', tipe ='$tipe', warna = '$warna', tahun= '$tahun', tgl_bstkb = '$tgl_bstkb'  WHERE no_rangka='$no_rangka'");
    header("location:kendaraanlihat.php");
}
?>