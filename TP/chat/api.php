<?php
require_once "db.php";

header("Content-Type: application/json; charset=utf-8");

$res = $conn->query("SELECT id, pseudo, content, created_at FROM messages ORDER BY id DESC LIMIT 50");
$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode(array_reverse($rows));
?>
