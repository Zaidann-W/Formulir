<?php
include('koneksi.php');
$no = mysqli_real_escape_string($koneksi, $_GET['no']);

$hapus = mysqli_query($koneksi, "DELETE FROM data WHERE no='$no'");
if($hapus) {
    echo "Berhasil Terhapus dari Database";
    header("location: data.php");
} else {
    echo "Gagal Terhapus: " . mysqli_error($koneksi);
}
?>

