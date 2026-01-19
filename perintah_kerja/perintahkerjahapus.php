<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['no_pkb'])) {
    $no_pkb=$_GET['no_pkb'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM perintah_kerja WHERE no_pkb='$no_pkb'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:perintahkerjalihat.php");
?>