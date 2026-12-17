<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
// field => [label, input type]
$fields = [
  'name' => ['Name','text'], 'brand' => ['Brand','text'], 'category' => ['Category','text'],
  'price' => ['Price','number'], 'stock' => ['Stock','number'], 'size' => ['Size','text'],
  'color' => ['Colour','text'], 'sku' => ['Code','text'], 'image' => ['Image link (optional)','url'],
  'description' => ['Description','text']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
      <span class="navbar-brand">Admin dashboard</span>
      <div>
        <a href="index.php" target="_blank" class="btn btn-outline-light btn-sm">View shop</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
  </nav>
  <main class="container-fluid py-4">
    <button id="add" class="btn btn-success mb-3">Add product</button>
    <div class="card card-body table-responsive">
      <table id="products" class="table table-striped w-100">
        <thead><tr>
          <?php foreach ($fields as $f): ?><th><?= $f[0] ?></th><?php endforeach; ?>
          <th>Actions</th>
        </tr></thead>
      </table>
    </div>
  </main>

  <div class="modal fade" id="modal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <form class="modal-content" id="form">
        <div class="modal-header">
          <h5 class="modal-title">Product details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <input type="hidden" name="id">
          <?php foreach ($fields as $key => [$label, $type]): ?>
          <label class="col-md-6"><?= $label ?>
            <input name="<?= $key ?>" type="<?= $type ?>" class="form-control"
              <?= $type === 'number' ? 'min="0"' : '' ?> <?= $key === 'image' ? '' : 'required' ?>>
          </label>
          <?php endforeach; ?>
        </div>
        <div class="modal-footer"><button class="btn btn-primary">Save product</button></div>
      </form>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
  <script>
  $(function () {
    const fields = <?= json_encode(array_keys($fields)) ?>;
    const modal = new bootstrap.Modal('#modal');
    const form = $('#form')[0];
    const columns = fields.map(f => ({ data: f, render: DataTable.render.text() }));
    columns.push({ data: null, orderable: false, className: 'text-nowrap',
      defaultContent: '<button class="btn btn-sm btn-warning edit">Edit</button> <button class="btn btn-sm btn-danger delete">Delete</button>' });
    const table = $('#products').DataTable({ ajax: 'api.php?action=list', columns, order: [] });

    const send = (action, data) => $.post('api.php?action=' + action, data)
      .done(() => { modal.hide(); table.ajax.reload(null, false); })
      .fail(x => alert(x.responseJSON?.error || 'Request failed'));
    const rowOf = button => table.row($(button).closest('tr')).data();

    $('#add').on('click', () => { form.reset(); form.elements.id.value = ''; modal.show(); });
    $('#products').on('click', '.edit', function () {
      const row = rowOf(this);
      ['id', ...fields].forEach(f => form.elements[f].value = row[f]);
      modal.show();
    });
    $('#products').on('click', '.delete', function () {
      const row = rowOf(this);
      if (confirm('Delete ' + row.name + '?')) send('delete', { id: row.id });
    });
    $('#form').on('submit', function (e) { e.preventDefault(); send('save', $(this).serialize()); });
  });
  </script>
</body>
</html>