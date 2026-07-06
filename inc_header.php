<?php
include_once("inc/inc_koneksi.php");
include_once("inc/inc_fungsi.php")
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamus Online Indonesia - Amahai</title>
    <link rel="stylesheet" href="<?php echo url_dasar() ?>/css/style.css">

</head>

<body>
    <nav>
        <div class="wrapper">
            <div class="logo"><a href='<?php echo url_dasar() ?>'>Kamus Amahai</a></div>
            <div class="menu">
                <ul>
                    <li><a href="<?php echo url_dasar() ?>#kamus">Kamus</a></li>
                    <li><a href="<?php echo url_dasar() ?>#sejarah">Sejarah</a></li>
                    <li><a href="<?php echo url_dasar() ?>#budaya">Budaya</a></li>
                    <li><a href="<?php echo url_dasar() ?>#galeri">Galeri</a></li>
                    <li><a href="<?php echo url_dasar() ?>#dokumentasi">Dokumentasi</a></li>
                    <li><a href="<?php echo url_dasar() ?>#kontak">kontak</a></li>
                    <li><a href="halaman_login.php" class="tbl-biru">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="wrapper">