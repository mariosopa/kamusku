<?php

include_once("inc/inc_koneksi.php");
include_once("inc/inc_fungsi.php");

$id = dapatkan_id();

$sql = "SELECT * FROM dokumen WHERE id='$id'";

$q = mysqli_query($koneksi, $sql);

$r = mysqli_fetch_assoc($q);

include_once("inc_header.php");

?>

<h1><?php echo $r['nama']; ?></h1>

<?php echo set_isi($r['isi']); ?>

<?php include_once("inc_footer.php"); ?>