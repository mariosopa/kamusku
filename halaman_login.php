<?php
include_once("inc/inc_koneksi.php");
include_once("inc/inc_fungsi.php");
?>

<body>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jenis Akun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        .pilihan {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card-pilih {
            width: 230px;
            height: 260px;
            background: #fff;
            border-radius: 15px;
            text-decoration: none;
            color: #333;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
            transition: .3s;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .card-pilih:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .25);
        }

        .card-pilih i {
            font-size: 80px;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        .card-pilih h3 {
            margin: 0;
            font-weight: bold;
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
            color: #364f6b;
        }
    </style>

</body>

<body>

    <div>

        <h1>Pilih Jenis Akun</h1>

        <div class="pilihan">

            <!-- USER -->
            <a href="pendaftaran.php" class="card-pilih">
                <i class="bi bi-person-circle"></i>
                <h3>User</h3>
            </a>

            <!-- ADMIN -->
            <a href="admin/login.php" class="card-pilih">
                <i class="bi bi-person-workspace"></i>
                <h3>Admin</h3>
            </a>

        </div>
        <!-- Tombol Kembali -->
        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-secondary px-4">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

        </div>

</body>