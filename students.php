<?php

$conn = new mysqli("localhost", "root", "", "school_db");

if ($conn->connect_error) {
    die("Database Connection Error: " . $conn->connect_error);
}

$sql = "SELECT * FROM students";

$result = $conn->query($sql);

$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

header("Content-Type: application/json");

echo json_encode($students, JSON_PRETTY_PRINT);

$conn->close();

?>

