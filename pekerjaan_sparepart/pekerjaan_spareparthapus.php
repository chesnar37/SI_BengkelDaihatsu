<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['id_pekerjaan_sparepart'])) {
    $id_pekerjaan_sparepart=$_GET['id_pekerjaan_sparepart'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM pekerjaan_sparepart WHERE id_pekerjaan_sparepart='$id_pekerjaan_sparepart'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:pekerjaan_sparepartlihat.php");
?>