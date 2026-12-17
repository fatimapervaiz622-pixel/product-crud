<?php
require 'db.php';
$products = $db->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shoe Corner</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <span class="navbar-brand">Shoe Corner</span>
      <a href="login.php" class="btn btn-outline-light btn-sm">Admin login</a>
    </div>
  </nav>
  <header class="container py-5 text-center">
    <h1 class="display-5 fw-bold">Shoes for every step</h1>
    <p class="lead">Sports, formal and casual pairs in one place.</p>
  </header>
  <main class="container pb-5">
    <div class="row g-4">
      <?php foreach ($products as $p): ?>
      <div class="col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <?php if ($p['image']): ?>
            <img src="<?= e($p['image']) ?>" class="card-img-top object-fit-cover" height="220" alt="<?= e($p['name']) ?>">
          <?php else: ?>
            <div class="bg-secondary-subtle text-center display-1 py-4">👟</div>
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= e($p['name']) ?></h5>
            <p class="text-muted mb-1"><?= e($p['brand']) ?>, <?= e($p['category']) ?></p>
            <p><?= e($p['description']) ?></p>
            <p class="small mb-0">Size: <?= e($p['size']) ?> | Colour: <?= e($p['color']) ?> | Code: <?= e($p['sku']) ?></p>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <strong>Rs <?= number_format($p['price']) ?></strong>
            <span class="badge text-bg-<?= $p['stock'] > 0 ? 'success' : 'danger' ?>"><?= $p['stock'] > 0 ? 'In stock' : 'Sold out' ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$products): ?><p class="text-center">No products yet.</p><?php endif; ?>
    </div>
  </main>
</body>
</html>