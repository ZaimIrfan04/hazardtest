<?php
header("Content-Type: application/json");
include 'db.php';

$sql = "SELECT * FROM hazard_reports ORDER BY created_at DESC";
$result = $conn->query($sql);

$hazards = [];
while ($row = $result->fetch_assoc()) {
    $hazards[] = $row;
}

echo json_encode($hazards);
$conn->close();
?>
