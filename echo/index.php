<?php ?>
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

    <div class="container col-md-6 mt-5">
    <h1>Formulir Pendaftaran</h1>
    <p>Silakan isi data dibawah ini dengan benar</p>

    <form method="POST" action="submit.php">
    <div class="mb-3">

        <label class="form-label">Nama:</label>
        <input class="form-control" type="text" name="nama" placeholder="Isi Dengan Nama..." required>
    
    </div>


    <div class="mb-3">
        <label class="form-label">Email:</label>
        <input class="form-control" type="email" name="email" placeholder="Isi Dengan Email..." required>
    </div>

    <div class="mb-3">
        <label class="form-label">Handphone:</label>
        <input class="form-control" type="number" name="handphone" placeholder="Isi dengan Handphone..." required>

    </div>

        <button class="btn btn-primary" type="submit">Submit</button>

    </form>
</div>

</body>
</html>
