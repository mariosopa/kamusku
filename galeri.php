<?php
include_once("inc/inc_koneksi.php");
include_once("inc/inc_fungsi.php");

$id = dapatkan_id();

$sql1 = "SELECT * FROM galeri where id = '$id'";
$q1   = mysqli_query($koneksi, $sql1);
$n1   = mysqli_num_rows($q1);
$r1   = mysqli_fetch_array($q1);

$nama = $r1['nama'];

?>
<?php include_once("inc_header.php") ?>

<?php

if ($nama == '') {
    echo "<div><p> Maaf data yang kamu cari tidak ditemukan </p></div>";
} else {
?>
    <style>
        .detail-galeri4 {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 40px;
        }

        .lokasi_foto4 {
            flex: 0 0 40%;
        }

        .lokasi_foto4 img {
            width: 100%;
            border-radius: 10px;
        }

        .lokasi_deskripsi4 {
            flex: 1;
        }

        .lokasi_deskripsi h1 {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: left;
        }
    </style>
    <div class="detail-galeri4">

        <div class="lokasi_foto4">
            <img src="<?php echo url_dasar() . "/gambar/" . galeri_foto($r1['id']) ?>" />
        </div>

        <div class="lokasi_deskripsi4">
            <h1><?php echo $r1['nama'] ?></h1>
            <?php echo set_isi($r1['isi']) ?>
        </div>

    </div>

<?php
}
?>
<p class="kolom3"><?php include_once("inc_footer.php") ?></p>