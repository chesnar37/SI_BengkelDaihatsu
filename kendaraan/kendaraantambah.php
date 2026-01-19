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
        <td> no rangka </td>
        <td> <input type="text" name="no_rangka">  </td>
    </tr>
    <tr><td> 
        customer
        <td><select name="id_customer" style="width:170px;">
        <option value="">--Pilih--</option>
        <?php
        include '../koneksi.php';
        $query=mysqli_query($conn, "SELECT * FROM customer");
        while ($data = mysqli_fetch_array($query)) {
        ?>
          
            <option value="<?php echo $data['id_customer'];?>" >
            <?php echo $data['nama'];?></option>
        <?php
        }
        ?></td>
        </select>
        </td></tr>

    <tr>
        <td> no mesin</td>
        <td> <input type="text" name="no_mesin"> </td>
    </tr>

    <tr>
        <td> tipe</td>
        <td> <input type="text" name="tipe"> </td>
    </tr>

    <tr>
        <td> warna</td>
        <td> <input type="text" name="warna"> </td>
    </tr>

    <tr>
        <td> tahun</td>
        <td> <input type="text" name="tahun"> </td>
    </tr>

    <tr>
        <td> tgl bstkb</td>
        <td> <input type="text" name="tgl_bstkb"> </td>
    </tr>


    <tr>
        <td><a class="kembali" href="kendaraanlihat.php">Kembali</a></td>
        <td><input type="submit" name="proses" value="Simpan"> </td>
    </tr>

</table>

</form>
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
    
    
    mysqli_query($conn, "INSERT INTO kendaraan VALUES('$no_rangka','$id_customer','$no_mesin', '$tipe', '$warna', '$tahun', '$tgl_bstkb' )");
    header("location:kendaraanlihat.php");
}
?>