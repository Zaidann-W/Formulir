<?php
include('koneksi.php');
$no = mysqli_real_escape_string($koneksi, $_GET['no']);
$data = mysqli_query($koneksi, "SELECT * FROM data WHERE no='$no'");
if(!$data) {
    die("Query Error: " . mysqli_error($koneksi));
}
$baris = mysqli_fetch_array($data);
if(!$baris) {
    die("Data tidak ditemukan");
}
            
?>
            
<html>
    <head>
        <title>Edit Formulir</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0G1n4gmtz2MlQnikT1wXgYs0g+OMhuP+IlRH9SENBOOLRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    <div class="container col-md-6 mt-5">
        <h1>Edit Data</h1>
        <p>Silakan edit data dibawah ini.</p>

        <form method="POST" action="update.php">
            <div class="mb-3">
                <label class="form-label">Nama:</label>
                <input class="form-control" value="<?php echo htmlspecialchars($baris['nama']); ?>" type="text" name="nama" placeholder="Isi Dengan Nama..." required>
                <input name="no" value="<?php echo htmlspecialchars($no); ?>" hidden>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input class="form-control" value="<?php echo htmlspecialchars($baris['email']); ?>" type="email" name="email" placeholder="Isi Dengan Email..." required>
            </div>

            <div class="mb-3">
                <label class="form-label">Handphone:</label>
                <input class="form-control" value="<?php echo htmlspecialchars($baris['handphone']); ?>" type="number" name="handphone" placeholder="Isi dengan Handphone..." required>
            </div>

            <button class="btn btn-primary" type="submit">Simpan</button>
            <a href="data.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>        
    </form>

</body>
</html>
