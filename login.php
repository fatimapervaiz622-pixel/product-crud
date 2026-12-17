<?php
session_start();
require 'db.php';
if (isset($_SESSION['admin'])) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $db->prepare('SELECT * FROM admin WHERE username = ?');
    $q->execute([trim($_POST['username'] ?? '')]);
    $user = $q->fetch();
    if ($user && hash_equals($user['password'], hash('sha256', $_POST['password'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $user['username'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Wrong username or password';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
  <form method="post" class="card card-body shadow-sm m-3 col-11 col-sm-6 col-lg-3">
    <h3 class="mb-3">Admin login</h3>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <input name="username" class="form-control mb-3" placeholder="Username" required>
    <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
    <button class="btn btn-dark">Log in</button>
    <a href="index.php" class="btn btn-link">Back to shop</a>
  </form>
</body>
</html>