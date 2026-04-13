<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';

session_name(SESSION_NAME);
session_start();
session_destroy();

setcookie('chefmate_token', '', ['expires' => time() - 3600, 'path' => '/']);

header('Content-Type: application/json');
jsonResponse(['success' => true, 'message' => 'Logged out']);
