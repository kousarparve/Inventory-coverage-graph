<?php
$conn = new mysqli("localhost", "root", "", "coverage_db");
if ($conn->connect_error) die("DB connection error");

$result = $conn->query("SELECT * FROM db_inventory ORDER BY part_type, model");
$row = $result->fetch_assoc();

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>
