<?php
include_once("inc/inc_koneksi.php");
include_once("inc/inc_fungsi.php");
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";

if ($kategori == "") {

    $id = dapatkan_id();

    $sql1 = "SELECT * FROM halaman WHERE id='$id'";
    $q1   = mysqli_query($koneksi, $sql1);
    $r1   = mysqli_fetch_assoc($q1);
}

?>
<?php include_once("inc_header.php") ?>


<?php

if ($kategori != "") {

    echo "<h1>" . ucfirst($kategori) . "</h1>";

    $sql = "SELECT * FROM halaman
          WHERE kategori='$kategori'
          ORDER BY tanggal_ditambahkan ASC";

    $q = mysqli_query($koneksi, $sql);

    while ($r = mysqli_fetch_assoc($q)) {
?>

        <hr>

        <div class="artikel">

            <h2><?php echo $r['judul']; ?></h2>

            <button class="tbl-pink"
                onclick="toggleIsi(<?php echo $r['id']; ?>)">
                Baca Selengkapnya
            </button>

            <div id="isi<?php echo $r['id']; ?>" class="isi-lengkap">

                <?php echo set_isi($r['isi']); ?>

            </div>

        </div>

        <hr>

    <?php
    }
} else {

    if (empty($r1)) {
        echo "<h3>Data tidak ditemukan</h3>";
    } else {
    ?>

        <p class="kolom2">
            <?php echo $r1['kutipan']; ?>
        </p>

        <h1>
            <?php echo $r1['judul']; ?>
        </h1>

        <?php
        echo set_isi($r1['isi']);
        ?>

<?php
    }
}
?>
<script>
    function toggleIsi(id) {

        let isi = document.getElementById("isi" + id);

        if (isi.style.display == "block") {

            isi.style.display = "none";

        } else {

            isi.style.display = "block";

        }

    }
</script>
<p class="kolom3"><?php include_once("inc_footer.php") ?></p>