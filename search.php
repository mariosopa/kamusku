<?php
include_once("inc/inc_koneksi.php");

$mysqli = $koneksi;

if ($mysqli->connect_error) {
    die("Koneksi gagal.");
}

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if ($keyword == '') {
    die("Masukkan kata.");
}

if (preg_match('/\d/', $keyword)) {
    die("Input tidak boleh mengandung angka.");
}


$sql = "SELECT indonesia, amahai, isi
        FROM kamus
        WHERE
            indonesia = ?
            OR amahai = ?
            OR indonesia LIKE ?
            OR amahai LIKE ?
            OR indonesia LIKE ?
            OR amahai LIKE ?
        ORDER BY
            CASE
                WHEN indonesia = ? THEN 1
                WHEN amahai = ? THEN 1

                WHEN indonesia LIKE ? THEN 2
                WHEN amahai LIKE ? THEN 2

                ELSE 3
            END,
            indonesia ASC
        LIMIT 10";

$stmt = $mysqli->prepare($sql);

$awal  = $keyword . " %";      // contoh: anak %
$tengah = "% " . $keyword . "%"; // contoh: % sapi%

$stmt->bind_param(
    "ssssssssss",
    $keyword,
    $keyword,
    $awal,
    $awal,
    $tengah,
    $tengah,
    $keyword,
    $keyword,
    $awal,
    $awal
);

$stmt->execute();

$result = $stmt->get_result();

$output = "";

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        $output .= "Indonesia : " . strip_tags($row["indonesia"]) . "\n";
        $output .= "Amahai    : " . strip_tags($row["amahai"]) . "\n";
        $output .= "Arti      : " . strip_tags($row["isi"]) . "\n";
        $output .= "-----------------------------------------\n";
    }
} else {

    $output .= "Kata \"$keyword\" tidak ditemukan.";
}

echo $output;

$stmt->close();
$mysqli->close();
