<?php
include('koneksi.php');

$no = mysqli_real_escape_string($koneksi, $_POST['no']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$handphone = mysqli_real_escape_string($koneksi, $_POST['handphone']);

// echo $nama . "<br>";
// echo $email . "<br>";
// echo $handphone . "<br>";

$update = mysqli_query($koneksi, "UPDATE data SET nama='$nama', email='$email', handphone='$handphone' WHERE no='$no'");

if($update) {
    echo "Berhasil Diperbarui";
    header("location: data.php");
} else {
    echo "Gagal Tidak Tersimpan: " . mysqli_error($koneksi);
}

?>