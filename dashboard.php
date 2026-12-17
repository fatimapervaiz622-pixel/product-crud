<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
$fields = [
  'name' => ['Name','text'], 'category' => ['Category','text'], 'price' => ['Price','number'],
  'stock' => ['Stock','number'], 'brand' => ['Brand','text'], 'size' => ['Size','text'],
  'color' => ['Colour','text'], 'sku' => ['Code','text'], 'image' => ['Image link (optional)','url'],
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
    <div class="text-white-50">Inventory Admin
      <a href="logout.php" class="btn btn-outline-light btn-sm ms-3">Logout</a>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row min-vh-100">
      <aside class="col-md-2 bg-white border-end py-3">
        <div class="nav nav-pills flex-column gap-1">
          <a class="nav-link link-secondary" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
          <a class="nav-link bg-primary-subtle text-primary fw-semibold" href="dashboard.php"><i class="bi bi-box me-2"></i>Products</a>
          <span class="nav-link disabled"><i class="bi bi-tag me-2"></i>Categories</span>
          <span class="nav-link disabled"><i class="bi bi-gear me-2"></i>Settings</span>
          <a class="nav-link link-secondary" href="index.php" target="_blank"><i class="bi bi-shop me-2"></i>View shop</a>
        </div>
      </aside>

      <main class="col-md-10 p-4">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <h4 class="fw-bold mb-0">Products</h4>
                <small class="text-muted">Manage catalog items, pricing, and stock.</small>
              </div>
              <button id="add" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Product</button>
            </div>
            <div class="table-responsive">
              <table id="products" class="table table-hover align-middle w-100">
                <thead class="table-light">
                  <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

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
              <?= $type === 'number' ? 'min="0" step="any"' : '' ?> <?= $key === 'image' ? '' : 'required' ?>>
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
    const badge = (text, style) => $('<span>').addClass('badge rounded-pill ' + style).text(text).prop('outerHTML');

    const table = $('#products').DataTable({
      ajax: 'api.php?action=list',
      order: [],
      pageLength: 5,
      layout: { topStart: 'search', topEnd: 'info', bottomStart: 'info', bottomEnd: 'paging' },
      language: { search: '', searchPlaceholder: 'Search products', paginate: { previous: 'Previous', next: 'Next' } },
      columnDefs: [{ targets: '_all', className: 'text-start py-3' }],
      columns: [
        { data: 'id', render: d => '#' + Number(d) },
        { data: 'name', render: DataTable.render.text() },
        { data: 'category', render: d => badge(d, 'text-bg-light') },
        { data: 'price', render: d => 'Rs ' + Number(d).toLocaleString() },
        { data: 'stock', render: d => badge(Number(d) + ' in stock',
            d < 20 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success') },
        { data: null, orderable: false, defaultContent:
            '<button class="btn btn-sm btn-warning edit" title="Edit"><i class="bi bi-pencil-fill"></i></button> ' +
            '<button class="btn btn-sm btn-danger delete" title="Delete"><i class="bi bi-trash-fill"></i></button>' }
      ]
    });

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