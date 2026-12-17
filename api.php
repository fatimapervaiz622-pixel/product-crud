<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

function fail($msg, $code = 422) {
    http_response_code($code);
    exit(json_encode(['error' => $msg]));
}
if (!isset($_SESSION['admin'])) fail('Please log in', 401);

$action = $_GET['action'] ?? 'list';
if ($action === 'list') {
    exit(json_encode(['data' => $db->query('SELECT * FROM products ORDER BY id DESC')->fetchAll()]));
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Use POST', 405);

$id = (int)($_POST['id'] ?? 0);
if ($action === 'delete') {
    $db->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
    exit(json_encode(['ok' => true]));
}

$fields = ['name','brand','category','price','stock','size','color','sku','description'];
$values = [];
foreach ($fields as $f) {
    $v = trim($_POST[$f] ?? '');
    if ($v === '') fail("Please fill in $f");
    $values[] = $v;
}

if (!empty($_FILES['photo']['name'])) {
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $file = $_FILES['photo'];
    $info = $file['error'] === UPLOAD_ERR_OK ? getimagesize($file['tmp_name']) : false;
    if (!$info || !isset($types[$info['mime']]) || $file['size'] > 2000000) {
        fail('Use a JPG, PNG or WEBP picture under 2 MB');
    }
    if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads');
    $path = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $types[$info['mime']];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $path)) fail('Picture could not be saved');
    $fields[] = 'image';
    $values[] = $path;
}

if ($id) {
    $values[] = $id;
    $db->prepare('UPDATE products SET ' . implode('=?, ', $fields) . '=? WHERE id=?')->execute($values);
} else {
    $marks = implode(',', array_fill(0, count($fields), '?'));
    $db->prepare('INSERT INTO products (' . implode(',', $fields) . ") VALUES ($marks)")->execute($values);
}
echo json_encode(['ok' => true]);