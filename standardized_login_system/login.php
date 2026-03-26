<?php
header('Content-Type: application/json');
session_start();
require_once 'db.php'; // Updated path

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->email) || !isset($data->password)) {
    echo json_encode(['status' => 'error', 'message' => 'Email and password are required.']);
    exit;
}

$email = trim($data->email);
$password = $data->password;

$stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    echo json_encode(['status' => 'success', 'message' => 'Login successful!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email or password.']);
}
?>