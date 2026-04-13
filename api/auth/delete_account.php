<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../middleware/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$user = authMiddleware();
$pdo = db();

try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user['id']]);

    // Cleary Session
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_start();
    }
    session_unset();
    session_destroy();
    
    // Clear JWT Cookie
    setcookie('chefmate_token', '', time() - 3600, '/');

    echo json_encode(['message' => 'Account deleted successfully']);
} catch (PDOException $e) {
    error_log("Account Deletion Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to delete account']);
}
