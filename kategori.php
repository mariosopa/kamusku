<?php
include_once("inc/inc_koneksi.php");
include_once("inc/inc_fungsi.php");
include_once("inc_header.php");

$kategori = $_GET['kategori'];

$sql = "SELECT * FROM halaman
        WHERE kategori='$kategori'
        ORDER BY tanggal_ditambahkan DESC";

$q = mysqli_query($koneksi, $sql);

?>

<h1>
    <?php echo ucfirst($kategori); ?>
</h1>

<?php

while ($r = mysqli_fetch_assoc($q)) {

?>

    <div class="artikel">

        <img src="<?php echo ambil_gambar($r['id']); ?>">

        <h2><?php echo $r['judul']; ?></h2>

        <p><?php echo $r['kutipan']; ?></p>

        <a href="<?php echo buat_link_halaman($r['id']); ?>">

            Baca Selengkapnya

        </a>

    </div>

<?php
}
?>

<?php include_once("inc_footer.php"); ?>