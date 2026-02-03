<?php
include('koneksi.php');

$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$handphone = mysqli_real_escape_string($koneksi, $_POST['handphone']);

// echo $nama . "<br>";
// echo $email . "<br>";
// echo $handphone . "<br>";

$submit = mysqli_query($koneksi, "INSERT INTO data (nama,email,handphone) VALUES ('$nama','$email','$handphone')");

if($submit) {
    echo "Berhasil Tersimpan Ke Database";
    header("location: data.php");
} else {
    echo "Gagal Tidak Tersimpan: " . mysqli_error($koneksi);
}

?>