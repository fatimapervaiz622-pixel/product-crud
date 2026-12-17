<?php
$db = new PDO('mysql:host=sql303.infinityfree.com;dbname=if0_43719855_product_db;charset=utf8mb4', 'if0_43719855', '5ORAWtWd2VhHfdQ', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
function e($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }