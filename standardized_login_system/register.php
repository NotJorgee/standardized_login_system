<?php
header('Content-Type: application/json');
require_once 'db.php'; // Updated path

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->name) || !isset($data->email) || !isset($data->password)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

$name = trim($data->name);
$email = trim($data->email);
$password = $data->password;

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['status' => 'error', 'message' => 'Email is already registered.']);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

try {
    $insertStmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
    $insertStmt->execute([$name, $email, $hashedPassword]);
    echo json_encode(['status' => 'success', 'message' => 'Registration successful!']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'An error occurred during registration.']);
}
?>