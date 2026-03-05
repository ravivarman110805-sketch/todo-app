<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/db.php';
require_once '../config/session.php';

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$uid = (int)$_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

if ($method === 'PUT') {
    $name = trim($input['name'] ?? '');
    $color = $input['avatar_color'] ?? '';

    if (!$name) {
        http_response_code(400);
        echo json_encode(['error' => 'Name cannot be empty']);
        exit();
    }

    $conn = getConnection();
    $stmt = $conn->prepare("UPDATE users SET name = ?, avatar_color = ? WHERE id = ?");
    $stmt->bind_param('ssi', $name, $color, $uid);

    if ($stmt->execute()) {
        // Update session to reflect new data
        $_SESSION['user_name'] = $name;
        $_SESSION['user_color'] = $color;

        echo json_encode(['message' => 'Profile updated successfully']);
    }
    else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update database']);
    }

    $conn->close();
}
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
