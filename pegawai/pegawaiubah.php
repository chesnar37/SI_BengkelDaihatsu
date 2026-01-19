<?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "SELECT * FROM pegawai WHERE id_pegawai = '$_GET[id_pegawai]'");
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
    <h4>FORM UBAH PEGAWAI</h4>
    
    <tr>
        <td> id pegawai </td>
        <td> <input type="text" name="id_pegawai" value="<?php echo $data['id_pegawai'];?>" readonly ></td>
    </tr>

    <tr><td> 
        no_pkb
        <td><select name="no_pkb" style="width:170px;">
        <?php
        include '../koneksi.php';
        $ambilpegawai=mysqli_query($conn, "SELECT * FROM perintah_kerja");
        while ($perintah_kerja = mysqli_fetch_array($ambilpegawai)) {
            $selected = ($data['no_pkb'] == $perintah_kerja['no_pkb']) ? 'selected' : '';
            echo "<option value='$perintah_kerja[no_pkb]' $selected>$perintah_kerja[no_pkb]</option>";
        }
        ?></td>
        </select>
        </td></tr>

   

    <tr>
        <td> nama pegawai</td>
        <td> <input type="text" name="Nama_pegawai" value="<?php echo $data['Nama_pegawai'];?>"> </td>
    </tr>
    

    <tr>
        <td><input type="submit" name="proses" value="Ubah pegawai">|<a class="kembali" href="pegawailihat.php">kembali</a> </td>
    </tr>
</form>
</table>

</html>

<?php

if (isset($_POST['proses'])){
    include '../koneksi.php';
    $id_pegawai = $_POST['id_pegawai'];
    $no_pkb= $_POST['no_pkb'];
    $Nama_pegawai= $_POST['Nama_pegawai'];
   
    
    
    mysqli_query($conn, "UPDATE pegawai SET no_pkb='$no_pkb', Nama_pegawai='$Nama_pegawai' WHERE id_pegawai='$id_pegawai'");
    header("location:pegawailihat.php");
}
?>