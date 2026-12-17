<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    http_response_code(401);
    exit(json_encode(['error' => 'Please log in']));
}

$action = $_GET['action'] ?? 'list';
if ($action === 'list') {
    exit(json_encode(['data' => $db->query('SELECT * FROM products ORDER BY id DESC')->fetchAll()]));
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

$id = (int)($_POST['id'] ?? 0);
if ($action === 'delete') {
    $db->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
} else {
    $fields = ['name','brand','category','price','stock','size','color','sku','image','description'];
    $values = [];
    foreach ($fields as $f) {
        $v = trim($_POST[$f] ?? '');
        if ($v === '' && $f !== 'image') {
            http_response_code(422);
            exit(json_encode(['error' => "Please fill in $f"]));
        }
        $values[] = $v;
    }
    if ($id) {
        $values[] = $id;
        $db->prepare('UPDATE products SET ' . implode('=?, ', $fields) . '=? WHERE id=?')->execute($values);
    } else {
        $marks = implode(',', array_fill(0, count($fields), '?'));
        $db->prepare('INSERT INTO products (' . implode(',', $fields) . ") VALUES ($marks)")->execute($values);
    }
}
echo json_encode(['ok' => true]);