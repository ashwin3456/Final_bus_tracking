<?php
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['name'], $data['email'], $data['password'], $data['role'])) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid request"]);
    exit;
}

$name = $conn->real_escape_string($data['name']);
$email = $conn->real_escape_string($data['email']);
$password = password_hash($data['password'], PASSWORD_DEFAULT);
$role = $conn->real_escape_string($data['role']);
$roll_number = isset($data['roll_number']) ? $conn->real_escape_string($data['roll_number']) : null;
$phone_number = isset($data['phone_number']) ? $conn->real_escape_string($data['phone_number']) : null;
$admin_number = isset($data['admin_number']) ? $conn->real_escape_string($data['admin_number']) : null;
$faculty_id = isset($data['faculty_id']) ? $conn->real_escape_string($data['faculty_id']) : null;

// Check if email already exists
$sqlCheck = "SELECT id FROM users WHERE email='$email'";
$resultCheck = $conn->query($sqlCheck);

if ($resultCheck && $resultCheck->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["message" => "Email already registered"]);
    exit;
}

$sql = "INSERT INTO users (name, email, password, role, roll_number, phone_number, admin_number, faculty_id) VALUES ('$name', '$email', '$password', '$role', '$roll_number', '$phone_number', '$admin_number', '$faculty_id')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["message" => "User registered successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Database error: " . $conn->error]);
}

$conn->close();
?>
