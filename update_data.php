<?php
$conn = new mysqli("localhost", "root", "", "coverage_db");
if ($conn->connect_error) {
    http_response_code(500);
    echo "DB connection failed";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST['id']);
    $column = $_POST['column'];
    $value = $_POST['value'];

    // Security: Only allow specific columns to be updated
    $allowed_columns = [
        "part_type", "model", "coverage_days", "arrival_week", "shipment_status"
    ];

    // Add all 20 weeks + partials
    $months = ['jul', 'aug', 'sep', 'oct', 'nov'];
    foreach ($months as $m) {
        for ($i = 1; $i <= 4; $i++) {
            $allowed_columns[] = "{$m}_wk{$i}";
            $allowed_columns[] = "{$m}_wk{$i}_partial";
        }
    }

    if (!in_array($column, $allowed_columns)) {
        http_response_code(400);
        echo "Invalid column name";
        exit;
    }

    // Prevent SQL injection with prepared statements
    $stmt = $conn->prepare("UPDATE db_inventory SET $column = ? WHERE id = ?");
    $stmt->bind_param("si", $value, $id);

    if ($stmt->execute()) {
        echo "Updated successfully";
    } else {
        http_response_code(500);
        echo "Update failed";
    }

    $stmt->close();
    $conn->close();
}
?>
