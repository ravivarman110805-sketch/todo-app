<?php
// Auto-setup: creates database and tables if they don't exist
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'todo_app');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_error) {
    die("<div style='color:red;font-family:monospace'>Connection failed: " . $conn->connect_error . "</div>");
}

$files = [
    __DIR__ . '/database/schema.sql',
    __DIR__ . '/database/migrate_auth.sql',
];

$allOk = true;
foreach ($files as $file) {
    $sql = file_get_contents($file);
    $conn->multi_query($sql);
    do {
        $conn->store_result();
    } while ($conn->next_result());
    if ($conn->errno && $conn->errno != 1060 /* duplicate column */) {
        echo "<div style='color:orange;font-family:monospace;padding:4px'>Note (" . basename($file) . "): " . $conn->error . "</div>";
    }
    else {
        echo "<div style='color:#10b981;font-family:monospace;padding:4px'>✓ " . basename($file) . " — OK</div>";
    }
}

$conn->close();
echo "<meta http-equiv='refresh' content='2;url=auth/login.php'>";
echo "<div style='font-family:monospace;padding:8px 4px;color:#6366f1'>Redirecting to login in 2s... <a href='auth/login.php' style='color:#818cf8'>Click here</a></div>";
