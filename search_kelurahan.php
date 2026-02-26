<?php
$conn = new mysqli("localhost", "root", "", "db_kelurahan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$keyword = $conn->real_escape_string($keyword);

$sql = "SELECT * FROM ref_wilayah_kelurahan 
        WHERE kelurahan LIKE '%$keyword%'";

$result = $conn->query($sql);

$data = array();

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>