<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
$fields = [
  'name' => ['Name','text'], 'category' => ['Category','text'], 'price' => ['Price','number'],
  'stock' => ['Stock','number'], 'brand' => ['Brand','text'], 'size' => ['Size','text'],
  'color' => ['Colour','text'], 'sku' => ['Code','text'], 'image' => ['Image link','url'],
  'description' => ['Description','text']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Product Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand fw-bold"><i class="bi bi-box-seam-fill text-primary me-2"></i>Product Manager</span>
    <div>
      <a href="index.php" target="_blank" class="btn btn-outline-light btn-sm">View shop</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </nav>

  <main class="container-fluid p-4">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="fw-bold mb-0">Products</h4>
          <button id="add" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Product</button>
        </div>
        <form id="rowForm"><input type="hidden" name="id"></form>
        <div class="table-responsive">
          <table id="products" class="table table-hover align-middle w-100">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <?php foreach ($fields as $f): ?><th><?= $f[0] ?></th><?php endforeach; ?>
                <th>Actions</th>
              </tr>
            </thead>
            <tfoot>
              <tr id="inputRow" class="d-none table-primary">
                <th>#</th>
                <?php foreach ($fields as $key => [$label, $type]): ?>
                <th><input form="rowForm" name="<?= $key ?>" type="<?= $type ?>" placeholder="<?= $label ?>"
                  class="form-control form-control-sm" style="min-width:110px"
                  <?= $type === 'number' ? 'min="0" step="any"' : '' ?> <?= $key === 'image' ? '' : 'required' ?>></th>
                <?php endforeach; ?>
                <th class="text-nowrap">
                  <button form="rowForm" class="btn btn-sm btn-success">Save</button>
                  <button type="button" id="cancel" class="btn btn-sm btn-secondary">Cancel</button>
                </th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
  <script>
  $(function () {
    const fields = <?= json_encode(array_keys($fields)) ?>;
    const form = $('#rowForm')[0];
    const columns = ['id', ...fields].map(f => ({ data: f, render: DataTable.render.text() }));
    columns.push({ data: null, orderable: false, className: 'text-nowrap', defaultContent:
      '<button class="btn btn-sm btn-warning edit"><i class="bi bi-pencil-fill"></i></button> ' +
      '<button class="btn btn-sm btn-danger delete"><i class="bi bi-trash-fill"></i></button>' });
    const table = $('#products').DataTable({ ajax: 'api.php?action=list', columns, order: [] });

    function openRow(row) {
      form.reset();
      form.elements.id.value = row ? row.id : '';
      if (row) fields.forEach(f => form.elements[f].value = row[f]);
      $('#inputRow').removeClass('d-none');
      form.elements.name.focus();
    }
    function closeRow() {
      form.reset();
      form.elements.id.value = '';
      $('#inputRow').addClass('d-none');
    }
    function send(action, data, done) {
      $.post('api.php?action=' + action, data)
        .done(() => { done(); table.ajax.reload(null, false); })
        .fail(x => alert(x.responseJSON?.error || 'Request failed'));
    }
    const rowOf = button => table.row($(button).closest('tr')).data();

    $('#add').on('click', () => openRow());
    $('#cancel').on('click', closeRow);
    $('#products').on('click', '.edit', function () { openRow(rowOf(this)); });
    $('#products').on('click', '.delete', function () {
      const row = rowOf(this);
      if (confirm('Delete ' + row.name + '?')) send('delete', { id: row.id }, closeRow);
    });
    $('#rowForm').on('submit', function (e) {
      e.preventDefault();
      send('save', $(this).serialize(), closeRow);
    });
  });
  </script>
</body>
</html>