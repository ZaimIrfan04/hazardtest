<?php
header("Content-Type: application/json");
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$user_name    = $conn->real_escape_string($data['user_name']);
$user_agent   = $conn->real_escape_string($data['user_agent']);
$device_info  = $conn->real_escape_string($data['device_info']);
$latitude     = $conn->real_escape_string($data['latitude']);
$longitude    = $conn->real_escape_string($data['longitude']);
$category     = $conn->real_escape_string($data['hazard_category']);
$description  = $conn->real_escape_string($data['hazard_description']);
$datetime     = date("Y-m-d H:i:s");

$sql = "INSERT INTO hazard_reports
        (user_name, report_datetime, user_agent, device_info, latitude, longitude, hazard_category, hazard_description)
        VALUES ('$user_name', '$datetime', '$user_agent', '$device_info', '$latitude', '$longitude', '$category', '$description')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success", "message" => "Hazard reported"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}

$conn->close();
?>