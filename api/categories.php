<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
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
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT c.*, COUNT(t.id) as todo_count FROM categories c LEFT JOIN todos t ON t.category_id=c.id AND t.user_id=? WHERE c.user_id=? GROUP BY c.id ORDER BY c.name");
        $stmt->bind_param('ii', $uid, $uid);
        $stmt->execute();
        $cats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['categories' => $cats]);
        $conn->close();
        break;
    case 'POST':
        if (empty($input['name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Name required']);
            break;
        }
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO categories (user_id, name, color, icon) VALUES (?, ?, ?, ?)");
        $name = $input['name'];
        $color = $input['color'] ?? '#6366f1';
        $icon = $input['icon'] ?? 'tag';
        $stmt->bind_param('isss', $uid, $name, $color, $icon);
        if ($stmt->execute()) {
            $nid = $conn->insert_id;
            $r = $conn->query("SELECT * FROM categories WHERE id=$nid");
            echo json_encode(['category' => $r->fetch_assoc(), 'message' => 'Created']);
        }
        else {
            http_response_code(500);
            echo json_encode(['error' => $stmt->error]);
        }
        $conn->close();
        break;
    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID required']);
            break;
        }
        $conn = getConnection();
        $stmt = $conn->prepare("DELETE FROM categories WHERE id=? AND user_id=?");
        $stmt->bind_param('ii', $id, $uid);
        if ($stmt->execute() && $stmt->affected_rows > 0)
            echo json_encode(['message' => 'Deleted']);
        else {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden or not found']);
        }
        $conn->close();
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
