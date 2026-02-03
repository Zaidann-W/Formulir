<html>
    <head>
        <title>Formulir</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0G1n4gmtz2MlQnikT1wXgYs0g+OMhuP+IlRH9SENBOOLRn5q+8nbTov4+1p" crossorigin="anonymous">
        </script>
    </head>
<body>
    <?php include('navbar.php'); ?>

    <div class="container mt-5">
    <h1>Data Formulir</h1>
    <p>Berikut adalah data yang sudah terdaftar</p>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Handphone</th>
                <th>Opsi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            include('koneksi.php');
            $data = mysqli_query($koneksi, "SELECT * FROM data");
            $no = 0;
            if($data) {
                while($baris = mysqli_fetch_array($data)) {
                    $no++;
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo $baris['nama']; ?></td>
                <td><?php echo $baris['email']; ?></td>
                <td><?php echo $baris['handphone']; ?></td>
                <td>
                    <a href="edit.php?no=<?php echo $baris ['no'] ?>">EDIT</a> 
                    <a href="hapus.php?no=<?php echo $baris ['no'] ?>">HAPUS</a>
                </td>
            </tr>
        <?php }
            } else {
                echo "<tr><td colspan='5'>Gagal mengambil data dari database</td></tr>";
            }
        ?>

        </tbody>
    </table>
</div>
</body>
</html>
