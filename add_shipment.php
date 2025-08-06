<?php
$conn = new mysqli("localhost", "root", "", "coverage_db");
if ($conn->connect_error) die("Connection failed");

$eta = $_POST['eta'];
$qty = $_POST['qty'];

if ($eta !== '' && $qty !== '') {
    $stmt = $conn->prepare("INSERT INTO db_shipments (eta, qty) VALUES (?, ?)");
    $stmt->bind_param("ss", $eta, $qty);
    $stmt->execute();
}
header("Location: index.php");
?>
