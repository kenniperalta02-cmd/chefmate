<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../middleware/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$user = authMiddleware();
$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['name']) || empty($data['email'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Name and email are required']);
    exit;
}

$name  = trim($data['name']);
$email = trim($data['email']);

// Simple email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email address']);
    exit;
}

$pdo = db();

try {
    // Check if email is taken by someone else
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $user['id']]);
    if ($stmt->fetch()) {
        http_response_code(409);
        echo json_encode(['error' => 'Email is already in use by another account']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $stmt->execute([$name, $email, $user['id']]);

    // Update session
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_start();
    }
    if (isset($_SESSION['user'])) {
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
    }

    echo json_encode([
        'message' => 'Profile updated successfully',
        'data' => ['name' => $name, 'email' => $email]
    ]);
} catch (PDOException $e) {
    error_log("Profile Update Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to update profile']);
}
