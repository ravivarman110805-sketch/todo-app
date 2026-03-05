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

// Enforce authentication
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
        getTodos($uid);
        break;
    case 'POST':
        createTodo($uid, $input);
        break;
    case 'PUT':
        updateTodo($uid, $id, $input);
        break;
    case 'DELETE':
        deleteTodo($uid, $id);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

function getTodos($uid)
{
    $conn = getConnection();
    $where = ['t.user_id = ?'];
    $params = [$uid];
    $types = 'i';

    if (!empty($_GET['status']) && in_array($_GET['status'], ['active', 'completed'])) {
        $where[] = 't.status = ?';
        $params[] = $_GET['status'];
        $types .= 's';
    }
    if (!empty($_GET['priority']) && in_array($_GET['priority'], ['low', 'medium', 'high'])) {
        $where[] = 't.priority = ?';
        $params[] = $_GET['priority'];
        $types .= 's';
    }
    if (!empty($_GET['category_id'])) {
        $where[] = 't.category_id = ?';
        $params[] = (int)$_GET['category_id'];
        $types .= 'i';
    }
    if (!empty($_GET['search'])) {
        $where[] = '(t.title LIKE ? OR t.description LIKE ?)';
        $search = '%' . $_GET['search'] . '%';
        $params[] = $search;
        $params[] = $search;
        $types .= 'ss';
    }

    $sql = "SELECT t.*, c.name as category_name, c.color as category_color
            FROM todos t
            LEFT JOIN categories c ON t.category_id = c.id AND c.user_id = ?
            WHERE " . implode(' AND ', $where) . "
            ORDER BY t.position ASC, t.created_at DESC";
    array_push($params, $uid);
    $types .= 'i';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $todos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Stats scoped to user
    $sStmt = $conn->prepare("SELECT
        COUNT(*) as total,
        SUM(status='completed') as completed,
        SUM(status='active') as active,
        SUM(status='active' AND due_date < CURDATE()) as overdue
        FROM todos WHERE user_id = ?");
    $sStmt->bind_param('i', $uid);
    $sStmt->execute();
    $stats = $sStmt->get_result()->fetch_assoc();

    echo json_encode(['todos' => $todos, 'stats' => $stats]);
    $conn->close();
}

function createTodo($uid, $input)
{
    if (empty($input['title'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Title required']);
        return;
    }
    $conn = getConnection();

    $posR = $conn->prepare("SELECT MAX(position) as m FROM todos WHERE user_id=?");
    $posR->bind_param('i', $uid);
    $posR->execute();
    $pos = ((int)($posR->get_result()->fetch_assoc()['m'] ?? 0)) + 1;

    $stmt = $conn->prepare("INSERT INTO todos (user_id, title, description, priority, due_date, category_id, position) VALUES (?,?,?,?,?,?,?)");
    $title = $input['title'];
    $desc = $input['description'] ?? null;
    $pri = in_array($input['priority'] ?? '', ['low', 'medium', 'high']) ? $input['priority'] : 'medium';
    $due = !empty($input['due_date']) ? $input['due_date'] : null;
    $cat = !empty($input['category_id']) ? (int)$input['category_id'] : null;
    $stmt->bind_param('issssis', $uid, $title, $desc, $pri, $due, $cat, $pos);

    if ($stmt->execute()) {
        $nid = $conn->insert_id;
        $r = $conn->query("SELECT t.*, c.name as category_name, c.color as category_color FROM todos t LEFT JOIN categories c ON t.category_id=c.id WHERE t.id=$nid");
        echo json_encode(['todo' => $r->fetch_assoc(), 'message' => 'Todo created']);
    }
    else {
        http_response_code(500);
        echo json_encode(['error' => $stmt->error]);
    }
    $conn->close();
}

function updateTodo($uid, $id, $input)
{
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID required']);
        return;
    }
    $conn = getConnection();

    // Verify ownership
    $own = $conn->prepare("SELECT id FROM todos WHERE id=? AND user_id=?");
    $own->bind_param('ii', $id, $uid);
    $own->execute();
    $own->store_result();
    if ($own->num_rows === 0) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        return;
    }

    $fields = [];
    $params = [];
    $types = '';
    if (isset($input['title'])) {
        $fields[] = 'title=?';
        $params[] = $input['title'];
        $types .= 's';
    }
    if (isset($input['description'])) {
        $fields[] = 'description=?';
        $params[] = $input['description'];
        $types .= 's';
    }
    if (isset($input['priority']) && in_array($input['priority'], ['low', 'medium', 'high'])) {
        $fields[] = 'priority=?';
        $params[] = $input['priority'];
        $types .= 's';
    }
    if (isset($input['status']) && in_array($input['status'], ['active', 'completed'])) {
        $fields[] = 'status=?';
        $params[] = $input['status'];
        $types .= 's';
    }
    if (array_key_exists('due_date', $input)) {
        $fields[] = 'due_date=?';
        $params[] = $input['due_date'] ?: null;
        $types .= 's';
    }
    if (array_key_exists('category_id', $input)) {
        $fields[] = 'category_id=?';
        $params[] = $input['category_id'] ?: null;
        $types .= 's';
    }
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['error' => 'No fields']);
        return;
    }

    $params[] = $id;
    $types .= 'i';
    $stmt = $conn->prepare("UPDATE todos SET " . implode(',', $fields) . " WHERE id=?");
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        $r = $conn->query("SELECT t.*, c.name as category_name, c.color as category_color FROM todos t LEFT JOIN categories c ON t.category_id=c.id WHERE t.id=$id");
        echo json_encode(['todo' => $r->fetch_assoc(), 'message' => 'Updated']);
    }
    else {
        http_response_code(500);
        echo json_encode(['error' => $stmt->error]);
    }
    $conn->close();
}

function deleteTodo($uid, $id)
{
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID required']);
        return;
    }
    $conn = getConnection();
    $stmt = $conn->prepare("DELETE FROM todos WHERE id=? AND user_id=?");
    $stmt->bind_param('ii', $id, $uid);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo json_encode(['message' => 'Deleted']);
    }
    else {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden or not found']);
    }
    $conn->close();
}
