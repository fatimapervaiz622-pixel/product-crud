<?php
$db = new PDO('mysql:host=localhost;dbname=product_db;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
function e($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }