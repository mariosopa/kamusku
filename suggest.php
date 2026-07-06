<?php
header('Content-Type: application/json');

include_once("inc/inc_koneksi.php"); // sesuaikan dengan lokasi file koneksi

$mysqli = $koneksi;

if ($mysqli->connect_error) {
    echo json_encode([]);
    exit;
}

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if ($keyword == '') {
    echo json_encode([]);
    exit;
}

// Batasi panjang input
if (strlen($keyword) > 50) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, indonesia, amahai
        FROM kamus
        WHERE indonesia LIKE ?
           OR amahai LIKE ?
        LIMIT 10";

$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    echo json_encode([]);
    exit;
}

$like = "%{$keyword}%";

$stmt->bind_param("ss", $like, $like);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {

    $data[] = [
        "id" => $row["id"],
        "indonesia" => $row["indonesia"],
        "amahai" => $row["amahai"]
    ];
}

echo json_encode($data);

$stmt->close();
$mysqli->close();
